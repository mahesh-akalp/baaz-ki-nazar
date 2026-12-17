"""
Indic NLP Processing Module for Adivasi Samachar
Provides safe, non-invasive Indic text normalization and sentence splitting.
"""
import re
from typing import List, Optional

try:
    from indicnlp.normalize.indic_normalize import IndicNormalizerFactory
    from indicnlp.tokenize import sentence_tokenize, indic_tokenize
    from indicnlp.transliterate import unicode_transliterate
    INDIC_NLP_AVAILABLE = True
except ImportError:
    INDIC_NLP_AVAILABLE = False


class IndicEngine:
    """
    Encapsulates Indic NLP operations with graceful fallbacks
    if indic-nlp-library is ever missing or disabled.
    """

    def __init__(self):
        self._factory = None
        self._normalizers = {}
        if INDIC_NLP_AVAILABLE:
            try:
                self._factory = IndicNormalizerFactory()
            except Exception as e:
                print(f"[IndicEngine] Warning initializing factory: {e}")

    def is_available(self) -> bool:
        return INDIC_NLP_AVAILABLE and self._factory is not None

    def get_normalizer(self, lang: str = "hi"):
        if not self.is_available():
            return None
        if lang not in self._normalizers:
            try:
                self._normalizers[lang] = self._factory.get_normalizer(lang)
            except Exception as e:
                print(f"[IndicEngine] Error getting normalizer for {lang}: {e}")
                return None
        return self._normalizers.get(lang)

    def normalize(self, text: str, lang: str = "hi") -> str:
        """
        Normalize Indic Unicode text (Nuktas, pipe to purna virama, colon to visarga, zero-width chars).
        Falls back to regex cleanup if library normalizer fails.
        """
        if not text:
            return ""

        normalizer = self.get_normalizer(lang)
        if normalizer is not None:
            try:
                return normalizer.normalize(text)
            except Exception as e:
                print(f"[IndicEngine] Normalizer exception: {e}")

        # Safe fallback regex normalization
        cleaned = text.replace("|", "\u0964")
        cleaned = re.sub(r'[\u200B-\u200D\uFEFF\u00AD]', '', cleaned)
        return cleaned

    def split_sentences(self, text: str, lang: str = "hi") -> List[str]:
        """
        Split Hindi/Indic text into sentences respecting abbreviations and honorifics.
        """
        if not text or not text.strip():
            return []

        cleaned = self.normalize(text, lang)

        if INDIC_NLP_AVAILABLE:
            try:
                splits = sentence_tokenize.sentence_split(cleaned, lang=lang)
                valid = [s.strip() for s in splits if s and s.strip()]
                if valid:
                    return valid
            except Exception as e:
                print(f"[IndicEngine] sentence_split exception: {e}")

        # Fallback split on purna virama, question mark, exclamation, or newline
        fallback_splits = re.split(r'([\u0964\?!\n]+)', cleaned)
        sentences = []
        for i in range(0, len(fallback_splits) - 1, 2):
            sent = (fallback_splits[i] + fallback_splits[i + 1]).strip()
            if sent:
                sentences.append(sent)
        if len(fallback_splits) % 2 == 1 and fallback_splits[-1].strip():
            sentences.append(fallback_splits[-1].strip())

        return sentences if sentences else [cleaned]

    def tokenize(self, text: str, lang: str = "hi") -> List[str]:
        """
        Tokenize words in Indic text.
        """
        if not text:
            return []
        cleaned = self.normalize(text, lang)
        if INDIC_NLP_AVAILABLE:
            try:
                return indic_tokenize.trivial_tokenize(cleaned, lang=lang)
            except Exception:
                pass
        return cleaned.split()

    def transliterate(self, text: str, source_lang: str = "hi", target_lang: str = "gu") -> str:
        """
        Transliterate between Indic scripts (e.g., Hindi to Gujarati).
        """
        if not text or not INDIC_NLP_AVAILABLE:
            return text
        try:
            return unicode_transliterate.UnicodeIndicTransliterator.transliterate(
                text, source_lang, target_lang
            )
        except Exception:
            return text


# Global singleton instance
indic_engine = IndicEngine()
