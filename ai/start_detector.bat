@echo off
echo Starting SmokeGuard AI Detector...
cd /d "%~dp0"
python detector.py %*
pause
