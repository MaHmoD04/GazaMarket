@echo off
rem artisan serve fails when the folder path has Arabic letters, so PHP is started from public with a relative path
cd /d "%~dp0"
set "PHP=%~dp0php\php.exe"
if not exist "%PHP%" set "PHP=php"
"%PHP%" setup.php || goto fail

rem When .env uses MySQL and it is off, start the MySQL that ships with WAMP
set "DBTYPE=" & set "DBPORT=3306" & set "WAITS=0"
for /f "tokens=2 delims==" %%a in ('findstr /b "DB_CONNECTION=" .env') do set "DBTYPE=%%a"
for /f "tokens=2 delims==" %%a in ('findstr /b "DB_PORT=" .env') do set "DBPORT=%%a"
if /i not "%DBTYPE%"=="mysql" goto ready
call :dbup && goto ready
echo Starting MySQL...
set "MY=C:\wamp64\bin\mysql\mysql8.0.18"
if exist "%MY%\bin\mysqld.exe" start "MySQL - keep open" /min "%MY%\bin\mysqld.exe" --no-defaults --console --port=%DBPORT% --bind-address=127.0.0.1 --datadir="%MY%\data" --default-authentication-plugin=mysql_native_password --innodb-buffer-pool-size=256M --innodb-log-file-size=64M --skip-log-bin --mysqlx=0
:waitdb
ping -n 3 127.0.0.1 >nul
call :dbup && goto ready
set /a WAITS+=1
if %WAITS% lss 15 goto waitdb
echo MySQL is not running on port %DBPORT%. Open WAMP, wait for the green icon, then run this file again.
goto end

:ready
"%PHP%" artisan view:clear
"%PHP%" artisan migrate --force || goto fail
"%PHP%" artisan db:seed --force || goto fail
if exist storage\first-run "%PHP%" artisan market:demo && del storage\first-run
echo.
echo Site:     http://127.0.0.1:8000
echo Admin user and password: see OWNER_USERNAME and OWNER_PASSWORD in the .env file
echo Keep this window open while using the site.
if not "%1"=="nobrowser" start "" http://127.0.0.1:8000
cd public
"%PHP%" -d opcache.cache_id=%RANDOM%%RANDOM% -S 127.0.0.1:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
goto end
:fail
echo Setup failed. Read the error above.
:end
pause
exit /b

:dbup
"%PHP%" -r "exit(@fsockopen('127.0.0.1',(int)$argv[1],$e,$m,2)?0:1);" %DBPORT% >nul 2>nul
exit /b %errorlevel%
