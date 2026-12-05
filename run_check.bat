@echo off
cd /d "C:\Users\Arlene Gaba\Desktop\E-GYM"
"C:\laragon\bin\php\php-8.4.5-nts-Win32-vs17-x64\php.exe" -r "require 'vendor/autoload.php'; $app = require 'bootstrap/app.php'; $app->boot(); echo 'Organizers: ' . DB::table('organizers')->count() . PHP_EOL; echo 'Requests: ' . DB::table('event_requests')->count() . PHP_EOL; echo 'Admins: ' . DB::table('admins')->count() . PHP_EOL;"
