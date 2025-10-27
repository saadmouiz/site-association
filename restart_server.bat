@echo off
echo Redémarrage du serveur Laravel...
echo.

REM Arrêter le serveur s'il est en cours d'exécution
taskkill /f /im php.exe 2>nul

REM Attendre un moment
timeout /t 2 /nobreak >nul

REM Démarrer le serveur
echo Démarrage du serveur sur http://127.0.0.1:8000
php artisan serve

pause
