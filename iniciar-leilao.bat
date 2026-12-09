@echo off
chcp 65001 >nul
title Cha e Lance - Docker + Cloudflare Tunnel
cd /d "%~dp0"

echo ============================================================
echo   CHA ^& LANCE - Build Docker + Link Publico (Cloudflare)
echo ============================================================
echo.

docker info >nul 2>&1
if errorlevel 1 (
    echo [ERRO] O Docker Desktop nao esta rodando!
    echo Abra o Docker Desktop, aguarde iniciar e clique neste arquivo novamente.
    echo.
    pause
    exit /b 1
)

echo [1/2] Fazendo build e subindo os containers...
docker compose up -d --build
if errorlevel 1 (
    echo.
    echo [ERRO] Falha ao subir os containers. Verifique as mensagens acima.
    pause
    exit /b 1
)

echo.
echo [2/2] Aguardando o Cloudflare gerar o link publico...

powershell -NoProfile -Command "$u=$null; for($i=0;$i -lt 30;$i++){ $l=(docker compose logs --tail=100 tunnel 2>&1) -join [char]10; $m=[regex]::Matches($l,'https://[a-zA-Z0-9-]+\.trycloudflare\.com'); if($m.Count -gt 0){ $u=$m[$m.Count-1].Value; break }; Start-Sleep 1 }; if($u){ Set-Clipboard -Value $u; Set-Content -Path '%TEMP%\leilao_url.txt' -Value $u -NoNewline } else { Remove-Item '%TEMP%\leilao_url.txt' -ErrorAction SilentlyContinue }"

set "PUBLIC_URL="
if exist "%TEMP%\leilao_url.txt" (
    set /p PUBLIC_URL=<"%TEMP%\leilao_url.txt"
    del "%TEMP%\leilao_url.txt" >nul 2>&1
)

echo.
if defined PUBLIC_URL (
    echo ============================================================
    echo   TUDO PRONTO! LINK COPIADO PARA A AREA DE TRANSFERENCIA
    echo ============================================================
    echo.
    echo   Link Publico: %PUBLIC_URL%
    echo   Link Local:   http://localhost:8080
    echo   Login Admin:  admin@cha.com / 12345678
    echo.
    echo   E so dar Ctrl+V no WhatsApp ou navegador!
    echo ============================================================
) else (
    echo [AVISO] Nao foi possivel capturar o link em 30 segundos.
    echo Confira os logs manualmente com: docker compose logs tunnel
)

echo.
pause