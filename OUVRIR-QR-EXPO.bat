@echo off
setlocal EnableDelayedExpansion
title QR Code Expo Go
cd /d "%~dp0"

set "LAN_IP=192.168.11.14"
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"192.168."') do (
  set "TMP=%%a"
  set "LAN_IP=!TMP: =!"
  goto :found
)
:found

echo IP detectee (Wi-Fi) : %LAN_IP%
echo.
echo Ouverture de la page QR + fenetre Expo (le QR s affiche dans le terminal)...
start "" "%~dp0dev\expo-qr.html?host=%LAN_IP%&port=8082"

timeout /t 1 /nobreak >nul
start "Expo Go - SCAN ICI" cmd /k "cd /d "%~dp0mobile" && set CI=false && set EXPO_NO_TELEMETRY=1 && npx expo start --lan -c --port 8082"

echo.
echo Si la page QR ne s ouvre pas, double-cliquez : public\expo-qr.html
echo URL manuelle dans Expo Go : exp://%LAN_IP%:8082
pause
