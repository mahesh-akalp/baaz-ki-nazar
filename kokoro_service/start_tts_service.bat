@echo off
title Kokoro TTS Service (English and Hindi)
cd /d "%~dp0"
echo Starting Kokoro TTS Engine on http://127.0.0.1:7860...
python server.py
pause
