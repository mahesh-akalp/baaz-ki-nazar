<?php

namespace App\Services;

class SpeechNormalizer
{
    /**
     * Convert Indic scripts' native digits (0-9) to ASCII digits.
     */
    public static function normalizeDigits(string $text): string
    {
        $indicDigits = [
            // Devanagari (Hindi, Marathi)
            '०' => '0', '१' => '1', '२' => '2', '३' => '3', '४' => '4',
            '५' => '5', '६' => '6', '७' => '7', '८' => '8', '९' => '9',
            // Gujarati
            '૦' => '0', '૧' => '1', '૨' => '2', '૩' => '3', '૪' => '4',
            '૫' => '5', '૬' => '6', '૭' => '7', '૮' => '8', '૯' => '9',
            // Bengali
            '০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4',
            '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9',
            // Tamil
            '௦' => '0', '௧' => '1', '௨' => '2', '௩' => '3', '௪' => '4',
            '௫' => '5', '௬' => '6', '௭' => '7', '௮' => '8', '௯' => '9',
        ];

        return strtr($text, $indicDigits);
    }

    public static function normalize(string $text, string $lang): string
    {
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = self::normalizeDigits($text);

        // Remove commas in numbers (e.g. 10,00,000 or 10,000)
        $text = preg_replace('/(?<=\d),(?=\d)/u', '', $text);

        return match ($lang) {
            'hi' => self::normalizeHindi($text),
            'gu' => self::normalizeGujarati($text),
            'mr' => self::normalizeMarathi($text),
            'bn' => self::normalizeBengali($text),
            'ta' => self::normalizeTamil($text),
            default => self::normalizeEnglish($text),
        };
    }

    private static function normalizeHindi(string $text): string
    {
        $hindiWords = [
            0 => 'शून्य', 1 => 'एक', 2 => 'दो', 3 => 'तीन', 4 => 'चार', 5 => 'पांच',
            6 => 'छह', 7 => 'सात', 8 => 'आठ', 9 => 'नौ', 10 => 'दस',
            11 => 'ग्यारह', 12 => 'बारह', 13 => 'तेरह', 14 => 'चौदह', 15 => 'पंद्रह',
            16 => 'सोलह', 17 => 'सत्रह', 18 => 'अठारह', 19 => 'उन्नीस', 20 => 'बीस',
            21 => 'इक्कीस', 22 => 'बाईस', 23 => 'तेईस', 24 => 'चौबीस', 25 => 'पच्चीस',
            26 => 'छब्बीस', 27 => 'सत्ताईस', 28 => 'अट्ठाईस', 29 => 'उनतीस', 30 => 'तीस',
            31 => 'इकतीस', 32 => 'बत्तीस', 33 => 'तैंतीस', 34 => 'चौंतीस', 35 => 'पैंतीस',
            36 => 'छत्तीस', 37 => 'सैंतीस', 38 => 'अड़तीस', 39 => 'उनतालीस', 40 => 'चालीस',
            41 => 'इकतालीस', 42 => 'बयालीस', 43 => 'तैंतालीस', 44 => 'चवालीस', 45 => 'पैंतालीस',
            46 => 'छियालीस', 47 => 'सैंतालीस', 48 => 'अड़तालीस', 49 => 'उनचास', 50 => 'पचास',
            51 => 'इक्यावन', 52 => 'बावन', 53 => 'तिरेपन', 54 => 'चौवन', 55 => 'पचपन',
            56 => 'छप्पन', 57 => 'सत्तावन', 58 => 'अट्ठावन', 59 => 'उनसठ', 60 => 'साठ',
            61 => 'इकसठ', 62 => 'बासठ', 63 => 'तिरेसठ', 64 => 'चौंसठ', 65 => 'पैंसठ',
            66 => 'छियासठ', 67 => 'सरसठ', 68 => 'अड़सठ', 69 => 'उनहत्तर', 70 => 'सत्तर',
            71 => 'इकहत्तर', 72 => 'बहत्तर', 73 => 'तिहत्तर', 74 => 'चौहत्तर', 75 => 'पचहत्तर',
            76 => 'छिहत्तर', 77 => 'सतहत्तर', 78 => 'अठहत्तर', 79 => 'उनासी', 80 => 'अस्सी',
            81 => 'इक्यासी', 82 => 'बयासी', 83 => 'तिरासी', 84 => 'चौरासी', 85 => 'पचासी',
            86 => 'छियासी', 87 => 'सत्तासी', 88 => 'अट्ठासी', 89 => 'नवासी', 90 => 'नब्बे',
            91 => 'इक्यानवे', 92 => 'बानवे', 93 => 'तिरानवे', 94 => 'चौरानवे', 95 => 'पंचानवे',
            96 => 'छियानवे', 97 => 'सत्तानवे', 98 => 'अट्ठानवे', 99 => 'निन्यानवे', 100 => 'सौ'
        ];

        $numToHindi = function ($n) use (&$numToHindi, $hindiWords): string {
            $num = (int)$n;
            if (isset($hindiWords[$num])) return $hindiWords[$num];
            if ($num < 1000) {
                $h = intdiv($num, 100);
                $rem = $num % 100;
                return ($hindiWords[$h] ?? $h) . ' सौ' . ($rem > 0 ? ' ' . ($hindiWords[$rem] ?? $numToHindi($rem)) : '');
            }
            if ($num < 100000) {
                $th = intdiv($num, 1000);
                $rem = $num % 1000;
                return $numToHindi($th) . ' हज़ार' . ($rem > 0 ? ' ' . $numToHindi($rem) : '');
            }
            if ($num < 10000000) {
                $lakh = intdiv($num, 100000);
                $rem = $num % 100000;
                return $numToHindi($lakh) . ' लाख' . ($rem > 0 ? ' ' . $numToHindi($rem) : '');
            }
            if ($num < 100000000000) {
                $crore = intdiv($num, 10000000);
                $rem = $num % 10000000;
                return $numToHindi($crore) . ' करोड़' . ($rem > 0 ? ' ' . $numToHindi($rem) : '');
            }
            return (string)$num;
        };

        // Ordinals e.g. 1st, 2nd, 1ला, 2रा, 7वां, 10वीं
        $ordinals = [
            '1st' => 'पहला', '2nd' => 'दूसरा', '3rd' => 'तीसरा', '4th' => 'चौथा',
            '1ला' => 'पहला', '1ली' => 'पहली', '1लो' => 'पहला', '1वां' => 'पहला', '1वीं' => 'पहली',
            '2रा' => 'दूसरा', '2री' => 'दूसरी', '2रो' => 'दूसरा', '2वां' => 'दूसरा', '2वीं' => 'दूसरी',
            '3रा' => 'तीसरा', '3री' => 'तीसरी', '3रो' => 'तीसरा', '3वां' => 'तीसरा', '3वीं' => 'तीसरी',
            '4था' => 'चौथा', '4थी' => 'चौथी', '4थो' => 'चौथा', '4वां' => 'चौथा', '4वीं' => 'चौथी',
            '5वां' => 'पांचवां', '5वीं' => 'पांचवीं',
            '6वां' => 'छठा', '6वीं' => 'छठी',
            '7वां' => 'सातवां', '7वीं' => 'सातवीं',
            '8वां' => 'आठवां', '8वीं' => 'आठवीं',
            '9वां' => 'नौवां', '9वीं' => 'नौवीं',
            '10वां' => 'दसवां', '10वीं' => 'दसवीं',
        ];
        foreach ($ordinals as $pat => $rep) {
            $text = preg_replace('/\b' . preg_quote($pat, '/') . '/ui', $rep, $text);
        }

        // Time format e.g. 10:30, 2:15, 12:00
        $text = preg_replace_callback('/(\d{1,2}):(\d{2})/u', function ($m) use ($numToHindi) {
            $h = (int)$m[1];
            $min = (int)$m[2];
            if ($min === 0) return $numToHindi($h) . ' बजे';
            if ($min === 15) return 'सवा ' . $numToHindi($h);
            if ($min === 30) return ($h === 1 ? 'डेढ़' : ($h === 2 ? 'ढाई' : 'साढ़े ' . $numToHindi($h)));
            if ($min === 45) return 'पौने ' . $numToHindi($h + 1);
            return $numToHindi($h) . ' बजकर ' . $numToHindi($min) . ' मिनट';
        }, $text);

        // Currencies & units
        $text = preg_replace('/(\d+)\s*%/u', '$1 प्रतिशत', $text);
        $text = preg_replace('/[₹]\s*(\d+)/u', '$1 रुपये', $text);
        $text = preg_replace('/\bRs\.?\s*(\d+)/ui', '$1 रुपये', $text);
        $text = preg_replace('/\$\s*(\d+)/u', '$1 डॉलर', $text);
        $text = preg_replace('/€\s*(\d+)/u', '$1 यूरो', $text);

        // Decimals e.g. 4.5 -> चार दशमलव पांच
        $text = preg_replace_callback('/(\d+)\.(\d+)/u', function ($m) use ($numToHindi) {
            $intPart = $numToHindi($m[1]);
            $decDigits = str_split($m[2]);
            $decWords = array_map(function ($d) use ($numToHindi) {
                return $numToHindi($d);
            }, $decDigits);
            return $intPart . ' दशमलव ' . implode(' ', $decWords);
        }, $text);

        // Convert any remaining isolated numbers (including attached with hindi words like 7चरणों -> सात चरणों)
        $text = preg_replace_callback('/(\d+)/u', function ($m) use ($numToHindi) {
            return ' ' . $numToHindi($m[1]) . ' ';
        }, $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function normalizeGujarati(string $text): string
    {
        $guWords = [
            0 => 'શૂન્ય', 1 => 'એક', 2 => 'બે', 3 => 'ત્રણ', 4 => 'ચાર', 5 => 'પાંચ',
            6 => 'છ', 7 => 'સાત', 8 => 'આઠ', 9 => 'નવ', 10 => 'દસ',
            11 => 'અગિયાર', 12 => 'બાર', 13 => 'તેર', 14 => 'ચૌદ', 15 => 'પંદર',
            16 => 'સોળ', 17 => 'સત્તર', 18 => 'અઢાર', 19 => 'ઓગણિસ', 20 => 'વીસ',
            21 => 'એકવીસ', 22 => 'બાવીસ', 23 => 'તેવીસ', 24 => 'ચોવીસ', 25 => 'પચ્ચીસ',
            26 => 'છવીસ', 27 => 'સત્તાવીસ', 28 => 'અઠ્ઠાવીસ', 29 => 'ઓગણત્રીસ', 30 => 'ત્રીસ',
            31 => 'એકત્રીસ', 32 => 'બત્રીસ', 33 => 'તેત્રીસ', 34 => 'ચોત્રીસ', 35 => 'પાંત્રીસ',
            36 => 'છત્રીસ', 37 => 'સડત્રીસ', 38 => 'અડત્રીસ', 39 => 'ઓગણચાલીસ', 40 => 'ચાલીસ',
            41 => 'એકતાલીસ', 42 => 'બેતાલીસ', 43 => 'તેતાલીસ', 44 => 'ચુંમાલીસ', 45 => 'પીસ્તાલીસ',
            46 => 'છેતાલીસ', 47 => 'સુડતાલીસ', 48 => 'અડતાલીસ', 49 => 'ઓગણપચાસ', 50 => 'પચાસ',
            51 => 'એકાવન', 52 => 'બાવન', 53 => 'ત્રેપન', 54 => 'ચોપન', 55 => 'પંચાવન',
            56 => 'છપ્પન', 57 => 'સત્તાવન', 58 => 'અઠ્ઠાવન', 59 => 'ઓગણસાઈઠ', 60 => 'સાઈઠ',
            61 => 'એકસઠ', 62 => 'બાસઠ', 63 => 'તેરસઠ', 64 => 'ચોસઠ', 65 => 'પાંસઠ',
            66 => 'છાસઠ', 67 => 'સડસઠ', 68 => 'અડસઠ', 69 => 'અગણોસિત્તેર', 70 => 'સિત્તેર',
            71 => 'એકોતેર', 72 => 'બોતેર', 73 => 'તેરોતેર', 74 => 'ચોતેર', 75 => 'પંચોતેર',
            76 => 'છોતેર', 77 => 'સંતોતેર', 78 => 'અઠોતેર', 79 => 'ઓગણાએંસી', 80 => 'એંસી',
            81 => 'એક્યાસી', 82 => 'બ્યાસી', 83 => 'ત્યાંસી', 84 => 'ચોર્યાસી', 85 => 'પંચાસી',
            86 => 'છ્યાસી', 87 => 'સત્તાસી', 88 => 'અઠ્યાસી', 89 => 'નેવ્યાસી', 90 => 'નેવું',
            91 => 'એકાણું', 92 => 'બાણું', 93 => 'ત્રાણું', 94 => 'ચોરાણું', 95 => 'પંચાણું',
            96 => 'છન્નું', 97 => 'સત્તાણું', 98 => 'અઠ્ઠાણું', 99 => 'નવ્વાણું', 100 => 'સો'
        ];

        $numToGu = function ($n) use (&$numToGu, $guWords): string {
            $num = (int)$n;
            if (isset($guWords[$num])) return $guWords[$num];
            if ($num < 1000) {
                $h = intdiv($num, 100);
                $rem = $num % 100;
                return ($guWords[$h] ?? $h) . ' સો' . ($rem > 0 ? ' ' . ($guWords[$rem] ?? $numToGu($rem)) : '');
            }
            if ($num < 100000) {
                $th = intdiv($num, 1000);
                $rem = $num % 1000;
                return $numToGu($th) . ' હજાર' . ($rem > 0 ? ' ' . $numToGu($rem) : '');
            }
            if ($num < 10000000) {
                $lakh = intdiv($num, 100000);
                $rem = $num % 100000;
                return $numToGu($lakh) . ' લાખ' . ($rem > 0 ? ' ' . $numToGu($rem) : '');
            }
            if ($num < 100000000000) {
                $crore = intdiv($num, 10000000);
                $rem = $num % 10000000;
                return $numToGu($crore) . ' કરોડ' . ($rem > 0 ? ' ' . $numToGu($rem) : '');
            }
            return (string)$num;
        };

        $text = preg_replace('/(\d+)\s*%/u', '$1 ટકા', $text);
        $text = preg_replace('/[₹]\s*(\d+)/u', '$1 રૂપિયા', $text);
        $text = preg_replace('/\bRs\.?\s*(\d+)/ui', '$1 રૂપિયા', $text);
        $text = preg_replace('/\$\s*(\d+)/u', '$1 ડોલર', $text);

        // Decimals
        $text = preg_replace_callback('/(\d+)\.(\d+)/u', function ($m) use ($numToGu) {
            $intPart = $numToGu($m[1]);
            $decDigits = str_split($m[2]);
            $decWords = array_map(function ($d) use ($numToGu) {
                return $numToGu($d);
            }, $decDigits);
            return $intPart . ' પોઇન્ટ ' . implode(' ', $decWords);
        }, $text);

        $text = preg_replace_callback('/(\d+)/u', function ($m) use ($numToGu) {
            return ' ' . $numToGu($m[1]) . ' ';
        }, $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function normalizeMarathi(string $text): string
    {
        $mrWords = [
            0 => 'शून्य', 1 => 'एक', 2 => 'दोन', 3 => 'तीन', 4 => 'चार', 5 => 'पाच',
            6 => 'सहा', 7 => 'सात', 8 => 'आठ', 9 => 'नऊ', 10 => 'दहा',
            11 => 'अकरा', 12 => 'बारा', 13 => 'तेरा', 14 => 'चौदा', 15 => 'पंधरा',
            16 => 'सोळा', 17 => 'सतरा', 18 => 'अठरा', 19 => 'एकोणीस', 20 => 'वीस',
            21 => 'एकवीस', 22 => 'बावीस', 23 => 'तेवीस', 24 => 'चोवीस', 25 => 'पंचवीस',
            26 => 'सव्वीस', 27 => 'सत्तावीस', 28 => 'अठ्ठावीस', 29 => 'एकोणतीस', 30 => 'तीस',
            31 => 'एकतीस', 32 => 'बत्तीस', 33 => 'तेहतीस', 34 => 'चौतीस', 35 => 'पस्तीस',
            36 => 'छत्तीस', 37 => 'सदतीस', 38 => 'अडतीस', 39 => 'एकोणचाळीस', 40 => 'चाळीस',
            41 => 'एक्केचाळीस', 42 => 'बेचाळीस', 43 => 'त्रेचाळीस', 44 => 'चव्वेचाळीस', 45 => 'पंचेचाळीस',
            46 => 'शेहेचाळीस', 47 => 'सत्तेचाळीस', 48 => 'अठ्ठेचाळीस', 49 => 'एकोणपन्नास', 50 => 'पन्नास',
            51 => 'एक्कावन्न', 52 => 'बावन्न', 53 => 'त्रेपन्न', 54 => 'चौपन्न', 55 => 'पंचावन्न',
            56 => 'छप्पन्न', 57 => 'सत्तावन्न', 58 => 'अट्ठావन्न', 59 => 'एकोणसाठ', 60 => 'साठ',
            61 => 'एकसष्ठ', 62 => 'बासष्ठ', 63 => 'त्रेसष्ठ', 64 => 'चौसष्ठ', 65 => 'पासष्ठ',
            66 => 'सहासष्ठ', 67 => 'सदुसष्ठ', 68 => 'अडुसष्ठ', 69 => 'एकोणसत्तर', 70 => 'सत्तर',
            71 => 'एकाहत्तर', 72 => 'बाहत्तर', 73 => 'त्र्याहत्तर', 74 => 'चौर्‍याहत्तर', 75 => 'पंचाहत्तर',
            76 => 'शहात्तर', 77 => 'सत्त्याहत्तर', 78 => 'अठ्ठ्याहत्तर', 79 => 'एकोणऐंशी', 80 => 'ऐंशी',
            81 => 'एक्याऐंशी', 82 => 'ब्याऐंशी', 83 => 'त्र्याऐंशी', 84 => 'चौऱ्याऐंशी', 85 => 'पंच्याऐंशी',
            86 => 'शहाऐंशी', 87 => 'सत्त्याऐंशी', 88 => 'अठ्ठ्याऐंशी', 89 => 'एकोणनव्वद', 90 => 'नव्वद',
            91 => 'एक्याण्णव', 92 => 'ब्याण्णव', 93 => 'त्र्याण्णव', 94 => 'चौऱ्याण्णव', 95 => 'पंच्याण्णव',
            96 => 'शहाण्णव', 97 => 'सत्त्याण्णव', 98 => 'अठ्ठ्याण्णव', 99 => 'नव्व्याण्णव', 100 => 'शंभर'
        ];

        $numToMr = function ($n) use (&$numToMr, $mrWords): string {
            $num = (int)$n;
            if (isset($mrWords[$num])) return $mrWords[$num];
            if ($num < 1000) {
                $h = intdiv($num, 100);
                $rem = $num % 100;
                return ($mrWords[$h] ?? $h) . ' शे' . ($rem > 0 ? ' ' . ($mrWords[$rem] ?? $numToMr($rem)) : '');
            }
            if ($num < 100000) {
                $th = intdiv($num, 1000);
                $rem = $num % 1000;
                return $numToMr($th) . ' हजार' . ($rem > 0 ? ' ' . $numToMr($rem) : '');
            }
            if ($num < 10000000) {
                $lakh = intdiv($num, 100000);
                $rem = $num % 100000;
                return $numToMr($lakh) . ' लाख' . ($rem > 0 ? ' ' . $numToMr($rem) : '');
            }
            if ($num < 100000000000) {
                $crore = intdiv($num, 10000000);
                $rem = $num % 10000000;
                return $numToMr($crore) . ' कोटी' . ($rem > 0 ? ' ' . $numToMr($rem) : '');
            }
            return (string)$num;
        };

        $text = preg_replace('/(\d+)\s*%/u', '$1 टक्के', $text);
        $text = preg_replace('/[₹]\s*(\d+)/u', '$1 रुपये', $text);
        $text = preg_replace('/\bRs\.?\s*(\d+)/ui', '$1 रुपये', $text);
        $text = preg_replace('/\$\s*(\d+)/u', '$1 डॉलर', $text);

        // Decimals
        $text = preg_replace_callback('/(\d+)\.(\d+)/u', function ($m) use ($numToMr) {
            $intPart = $numToMr($m[1]);
            $decDigits = str_split($m[2]);
            $decWords = array_map(function ($d) use ($numToMr) {
                return $numToMr($d);
            }, $decDigits);
            return $intPart . ' दशांश ' . implode(' ', $decWords);
        }, $text);

        $text = preg_replace_callback('/(\d+)/u', function ($m) use ($numToMr) {
            return ' ' . $numToMr($m[1]) . ' ';
        }, $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function normalizeBengali(string $text): string
    {
        $bnWords = [
            0 => 'শূন্য', 1 => 'এক', 2 => 'দুই', 3 => 'তিন', 4 => 'চার', 5 => 'পাঁচ',
            6 => 'ছয়', 7 => 'সাত', 8 => 'আট', 9 => 'নয়', 10 => 'দশ',
            11 => 'এগারো', 12 => 'বারো', 13 => 'তেরো', 14 => 'চৌদ্দ', 15 => 'পনেরো',
            16 => 'ষোলো', 17 => 'সতেরো', 18 => 'আঠারো', 19 => 'উনিশ', 20 => 'বিশ',
            21 => 'একুশ', 22 => 'বাইশ', 23 => 'তেইশ', 24 => 'চব্বিশ', 25 => 'পঁচিশ',
            26 => 'ছাব্বিশ', 27 => 'সাতাশ', 28 => 'আঠাশ', 29 => 'ঊনত্রিশ', 30 => 'ত্রিশ',
            31 => 'একত্রিশ', 32 => 'বত্রিশ', 33 => 'তেত্রিশ', 34 => 'চৌত্রিশ', 35 => 'পঁয়ত্রিশ',
            36 => 'ছত্রিশ', 37 => 'সাঁইত্রিশ', 38 => 'আটত্রিশ', 39 => 'ঊনচল্লিশ', 40 => 'চল্লিশ',
            41 => 'একচল্লিশ', 42 => 'বিয়াল্লিশ', 43 => 'তেতাল্লিশ', 44 => 'চুয়াল্লিশ', 45 => 'পঁয়তাল্লিশ',
            46 => 'ছেচল্লিশ', 47 => 'সাতচল্লিশ', 48 => 'আটচল্লিশ', 49 => 'ঊনপঞ্চাশ', 50 => 'পঞ্চাশ',
            51 => 'একান্ন', 52 => 'বায়ান্ন', 53 => 'তিপ্পান্ন', 54 => 'চুয়ান্ন', 55 => 'পঞ্চান্ন',
            56 => 'ছাপ্পান্ন', 57 => 'সাতান্ন', 58 => 'আটান্ন', 59 => 'ঊনষাট', 60 => 'ষাট',
            61 => 'একষট্টি', 62 => 'বাষট্টি', 63 => 'তেষট্টি', 64 => 'চৌষট্টি', 65 => 'পঁয়ষট্টি',
            66 => 'ছেষট্টি', 67 => 'সাতষট্টি', 68 => 'আটষট্টি', 69 => 'ঊনসত্তর', 70 => 'সত্তর',
            71 => 'একাত্তর', 72 => 'বাহাত্তর', 73 => 'তিয়াত্তর', 74 => 'চুয়াত্তর', 75 => 'পঁচাত্তর',
            76 => 'ছিয়াত্তর', 77 => 'সাতাত্তর', 78 => 'আটাত্তর', 79 => 'ঊনআশি', 80 => 'আশি',
            81 => 'একাশি', 82 => 'বিরাশি', 83 => 'তিরাশি', 84 => 'চুরাশি', 85 => 'পঁচাশি',
            86 => 'ছিয়াশি', 87 => 'সাতাশি', 88 => 'অষ্টআশি', 89 => 'ঊননব্বই', 90 => 'নব্বই',
            91 => 'একানব্বই', 92 => 'বিরানব্বই', 93 => 'তিরানব্বই', 94 => 'চুরানব্বই', 95 => 'পঁচানব্বই',
            96 => 'ছিয়ানব্বই', 97 => 'সাতানব্বই', 98 => 'আটানব্বই', 99 => 'নিরানব্বই', 100 => 'একশত'
        ];

        $numToBn = function ($n) use (&$numToBn, $bnWords): string {
            $num = (int)$n;
            if (isset($bnWords[$num])) return $bnWords[$num];
            if ($num < 1000) {
                $h = intdiv($num, 100);
                $rem = $num % 100;
                return ($bnWords[$h] ?? $h) . ' শত' . ($rem > 0 ? ' ' . ($bnWords[$rem] ?? $numToBn($rem)) : '');
            }
            if ($num < 100000) {
                $th = intdiv($num, 1000);
                $rem = $num % 1000;
                return $numToBn($th) . ' হাজার' . ($rem > 0 ? ' ' . $numToBn($rem) : '');
            }
            if ($num < 10000000) {
                $lakh = intdiv($num, 100000);
                $rem = $num % 100000;
                return $numToBn($lakh) . ' লাখ' . ($rem > 0 ? ' ' . $numToBn($rem) : '');
            }
            if ($num < 100000000000) {
                $crore = intdiv($num, 10000000);
                $rem = $num % 10000000;
                return $numToBn($crore) . ' কোটি' . ($rem > 0 ? ' ' . $numToBn($rem) : '');
            }
            return (string)$num;
        };

        $text = preg_replace('/(\d+)\s*%/u', '$1 শতাংশ', $text);
        $text = preg_replace('/[₹]\s*(\d+)/u', '$1 টাকা', $text);
        $text = preg_replace('/\bRs\.?\s*(\d+)/ui', '$1 টাকা', $text);
        $text = preg_replace('/\$\s*(\d+)/u', '$1 ডলার', $text);

        // Decimals
        $text = preg_replace_callback('/(\d+)\.(\d+)/u', function ($m) use ($numToBn) {
            $intPart = $numToBn($m[1]);
            $decDigits = str_split($m[2]);
            $decWords = array_map(function ($d) use ($numToBn) {
                return $numToBn($d);
            }, $decDigits);
            return $intPart . ' দশমিক ' . implode(' ', $decWords);
        }, $text);

        $text = preg_replace_callback('/(\d+)/u', function ($m) use ($numToBn) {
            return ' ' . $numToBn($m[1]) . ' ';
        }, $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function normalizeTamil(string $text): string
    {
        $taWords = [
            0 => 'பூஜ்ஜியம்', 1 => 'ஒன்று', 2 => 'இரண்டு', 3 => 'மூன்று', 4 => 'நான்கு', 5 => 'ஐந்து',
            6 => 'ஆறு', 7 => 'ஏழு', 8 => 'எட்டு', 9 => 'ஒன்பது', 10 => 'பத்து',
            11 => 'பதினொன்று', 12 => 'பன்னிரண்டு', 13 => 'பதின்மூன்று', 14 => 'பதினான்கு', 15 => 'பதினைந்து',
            16 => 'பதினாறு', 17 => 'பதினேழு', 18 => 'பதினெட்டு', 19 => 'பத்தொன்பது', 20 => 'இருபது',
            30 => 'முப்பது', 40 => 'நாற்பது', 50 => 'ஐம்பது', 60 => 'அறுபது', 70 => 'எழுபது', 80 => 'எண்பது', 90 => 'தொண்ணூறு', 100 => 'நூறு'
        ];

        $numToTa = function ($n) use (&$numToTa, $taWords): string {
            $num = (int)$n;
            if (isset($taWords[$num])) return $taWords[$num];
            if ($num < 100) {
                $tens = intdiv($num, 10) * 10;
                $units = $num % 10;
                return ($taWords[$tens] ?? (string)$tens) . ' ' . ($taWords[$units] ?? (string)$units);
            }
            if ($num < 1000) {
                $h = intdiv($num, 100);
                $rem = $num % 100;
                return ($taWords[$h] ?? $h) . ' நூறு' . ($rem > 0 ? ' ' . $numToTa($rem) : '');
            }
            if ($num < 100000) {
                $th = intdiv($num, 1000);
                $rem = $num % 1000;
                return $numToTa($th) . ' ஆயிரம்' . ($rem > 0 ? ' ' . $numToTa($rem) : '');
            }
            if ($num < 10000000) {
                $lakh = intdiv($num, 100000);
                $rem = $num % 100000;
                return $numToTa($lakh) . ' லட்சம்' . ($rem > 0 ? ' ' . $numToTa($rem) : '');
            }
            if ($num < 100000000000) {
                $crore = intdiv($num, 10000000);
                $rem = $num % 10000000;
                return $numToTa($crore) . ' கோடி' . ($rem > 0 ? ' ' . $numToTa($rem) : '');
            }
            return (string)$num;
        };

        $text = preg_replace('/(\d+)\s*%/u', '$1 சதவீதம்', $text);
        $text = preg_replace('/[₹]\s*(\d+)/u', '$1 ரூபாய்', $text);
        $text = preg_replace('/\bRs\.?\s*(\d+)/ui', '$1 ரூபாய்', $text);
        $text = preg_replace('/\$\s*(\d+)/u', '$1 டாலர்', $text);

        // Decimals
        $text = preg_replace_callback('/(\d+)\.(\d+)/u', function ($m) use ($numToTa) {
            $intPart = $numToTa($m[1]);
            $decDigits = str_split($m[2]);
            $decWords = array_map(function ($d) use ($numToTa) {
                return $numToTa($d);
            }, $decDigits);
            return $intPart . ' புள்ளி ' . implode(' ', $decWords);
        }, $text);

        $text = preg_replace_callback('/(\d+)/u', function ($m) use ($numToTa) {
            return ' ' . $numToTa($m[1]) . ' ';
        }, $text);

        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private static function normalizeEnglish(string $text): string
    {
        $text = preg_replace('/(\d+)\s*%/u', '$1 percent', $text);
        $text = preg_replace('/[₹]\s*(\d+)/u', '$1 rupees', $text);
        $text = preg_replace('/\$\s*(\d+)/u', '$1 dollars', $text);
        $text = preg_replace('/£\s*(\d+)/u', '$1 pounds', $text);
        $text = preg_replace('/€\s*(\d+)/u', '$1 euros', $text);

        return trim($text);
    }
}
