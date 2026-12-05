@echo off
cd /d "C:\Users\Arlene Gaba\Desktop\E-GYM"
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" artisan migrate:fresh --seed --force
echo EXIT_CODE=%ERRORLEVEL%
