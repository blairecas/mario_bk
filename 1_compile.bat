@echo off

echo.
echo ===========================================================================
echo Graphics
echo ===========================================================================
php -f ./scripts/convert_tiles_16.php
if %ERRORLEVEL% NEQ 0 ( exit /b )
php -f ./scripts/convert_sprites_16.php
if %ERRORLEVEL% NEQ 0 ( exit /b )
rem php -f ./scripts/convert_font.php
rem if %ERRORLEVEL% NEQ 0 ( exit /b )

set NAME=cpu
echo.
echo ===========================================================================
echo Compile %NAME%
echo ===========================================================================
php -f ../scripts/preprocess.php %NAME%.mac
if %ERRORLEVEL% NEQ 0 ( exit /b )
..\scripts\macro11.exe -ysl 32 -yus -l _%NAME%.lst _%NAME%.mac
if %ERRORLEVEL% NEQ 0 ( exit /b )
php -f ../scripts/lst2bin.php _%NAME%.lst %NAME%_bin.bin bbk
if %ERRORLEVEL% NEQ 0 ( exit /b )
del _%NAME%.mac
rem del _%NAME%.lst

rem php -f ../scripts/bin2wav.php ./%NAME%_bin.bin

start ..\..\bkemu\BK_x64.exe /C BK-0010-01 /B .\cpu_bin.bin
echo.