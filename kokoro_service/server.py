import io
import os
import re
import numpy as np
import soundfile as sf
from fastapi import FastAPI, HTTPException, Response
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from typing import List, Optional
from kokoro_onnx import Kokoro
from indic_engine import indic_engine

app = FastAPI(title="Kokoro TTS & Indic NLP Engine - English & Hindi")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "kokoro-v1.0.onnx")
VOICES_PATH = os.path.join(BASE_DIR, "voices-v1.0.bin")

print(f"Loading Kokoro ONNX model from {MODEL_PATH}...")
kokoro = Kokoro(MODEL_PATH, VOICES_PATH)
print("Kokoro ONNX engine ready.")


class SpeechRequest(BaseModel):
    model: str = "kokoro"
    input: str
    voice: str = "af_heart"
    response_format: str = "wav"
    speed: float = 1.0


class NlpRequest(BaseModel):
    text: str
    lang: str = "hi"


class NlpResponse(BaseModel):
    normalized_text: str
    sentences: List[str]
    word_count: int
    lang: str


@app.get("/health")
def health():
    return {
        "status": "healthy",
        "engine": "kokoro-onnx",
        "indic_nlp": indic_engine.is_available(),
        "supported_languages": ["en", "hi", "gu"],
        "voices": ["af_heart", "am_michael", "hf_alpha", "hf_beta", "hm_omega", "hm_psi"]
    }


@app.get("/v1/models")
def list_models():
    return {
        "data": [
            {"id": "kokoro", "object": "model", "owned_by": "kokoro"},
            {"id": "kokoro-82m", "object": "model", "owned_by": "kokoro"}
        ]
    }


@app.post("/v1/nlp/normalize")
def nlp_normalize(req: NlpRequest):
    """
    Normalize Indic text (Devanagari, Gujarati, etc.)
    """
    normalized = indic_engine.normalize(req.text, req.lang)
    return {"normalized_text": normalized, "lang": req.lang}


@app.post("/v1/nlp/process", response_model=NlpResponse)
def nlp_process(req: NlpRequest):
    """
    Process Indic text: normalize, split sentences, count tokens.
    """
    normalized = indic_engine.normalize(req.text, req.lang)
    sentences = indic_engine.split_sentences(normalized, req.lang)
    tokens = indic_engine.tokenize(normalized, req.lang)
    return NlpResponse(
        normalized_text=normalized,
        sentences=sentences,
        word_count=len(tokens),
        lang=req.lang
    )


@app.post("/v1/audio/speech")
@app.post("/tts/generate")
def generate_speech(req: SpeechRequest):
    text = (req.input or "").strip()
    if not text:
        raise HTTPException(status_code=400, detail="Text input is required")

    voice = req.voice.strip()
    if not voice:
        voice = "af_heart"

    # Select appropriate language: 'hi' for Hindi voices, 'en-us' for English
    is_hindi = voice.startswith("h") or bool(re.search(r'[\u0900-\u097F]', text))
    if is_hindi and not voice.startswith("h"):
        voice = "hf_alpha"  # Default Hindi voice
    
    lang = "hi" if is_hindi else "en-us"
    speed = max(0.5, min(2.0, float(req.speed or 1.0)))

    try:
        # If Hindi, normalize and split into natural sentences using Indic NLP
        if is_hindi and indic_engine.is_available():
            normalized = indic_engine.normalize(text, "hi")
            sentences = indic_engine.split_sentences(normalized, "hi")
        else:
            sentences = [text]

        # Multi-sentence synthesis with natural inter-sentence pauses
        if len(sentences) > 1:
            try:
                audio_segments = []
                sample_rate = 24000
                for sent in sentences:
                    seg_samples, sr = kokoro.create(
                        text=sent,
                        voice=voice,
                        speed=speed,
                        lang=lang
                    )
                    sample_rate = sr
                    audio_segments.append(seg_samples)
                    # 180ms silence pause between sentences
                    pause = np.zeros(int(sr * 0.18), dtype=seg_samples.dtype)
                    audio_segments.append(pause)
                # Concatenate all parts except the trailing pause
                samples = np.concatenate(audio_segments[:-1])
            except Exception as e:
                print(f"[Warning] Multi-sentence synthesis fallback: {e}")
                samples, sample_rate = kokoro.create(
                    text=text,
                    voice=voice,
                    speed=speed,
                    lang=lang
                )
        else:
            samples, sample_rate = kokoro.create(
                text=text,
                voice=voice,
                speed=speed,
                lang=lang
            )

        buf = io.BytesIO()
        sf.write(buf, samples, sample_rate, format='WAV')
        buf.seek(0)
        audio_bytes = buf.read()

        return Response(
            content=audio_bytes,
            media_type="audio/wav",
            headers={
                "Content-Disposition": "inline; filename=speech.wav",
                "Cache-Control": "public, max-age=604800, immutable"
            }
        )
    except Exception as e:
        print(f"Synthesis error: {e}")
        raise HTTPException(status_code=500, detail=str(e))


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="127.0.0.1", port=7860)
