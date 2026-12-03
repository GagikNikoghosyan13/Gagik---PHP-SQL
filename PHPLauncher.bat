
@echo off
setlocal
title Gagik - PHP-SQL Server

rem Locate the project directories
set "SERVER_DIR=%~dp0.."
set "PROJECT_DIR=%SERVER_DIR%\.."

rem Locate PHP and Website
set "PHP_EXE=%~dp0PHP\php.exe"
set "WEB_DIR=%PROJECT_DIR%\Website"

set "HOST=127.0.0.1"
set "PORT=8000"
set "URL=http://%HOST%:%PORT%/"

echo ==========================================
echo       GAGIK - PHP-SQL PHP LAUNCHER
echo ==========================================
echo.

echo Checking PHP...

if not exist "%PHP_EXE%" (
    echo ERROR: PHP executable not found!
    echo Expected: "%PHP_EXE%"
    pause
    exit /b 1
)

echo PHP found!

if not exist "-t "%PROJECT_DIR%"\index.php" (
    echo ERROR: Website index.php not found!
    echo Expected: "-t "%PROJECT_DIR%"\index.php"
    pause
    exit /b 1
)

echo Website found!
echo.
echo Starting PHP server...

start "" "%URL%"
"%PHP_EXE%" -S %HOST%:%PORT% -t "%WEB_DIR%"

echo.
echo Server stopped.
pause
endlocal
