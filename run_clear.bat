@echo off
cd /d "C:\Users\Arlene Gaba\Desktop\E-GYM"
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" artisan view:clear
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" artisan route:clear
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" artisan config:clear
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" artisan cache:clear
echo ALL DONE
