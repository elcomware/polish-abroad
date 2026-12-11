@echo off
setlocal
rem Polish Abroad on Elcomware Studio: run from the WordPress site folder, e.g. C:\laragon\www\polishabroad
set "HERE=%~dp0"
echo Polish Abroad setup, running in %CD%
where wp >nul 2>nul
if errorlevel 1 goto nowp
set "WP=call wp"
goto run
:nowp
if not exist wp-cli.phar goto missing
set "WP=php wp-cli.phar"
:run
echo Checking WordPress...
%WP% core is-installed
if errorlevel 1 goto nosite
echo Step 1 of 3: apply Harbour
%WP% eval-file "%HERE%00-apply-harbour.php"
if errorlevel 1 goto fail
echo Step 2 of 3: English and Polish
%WP% eval-file "%HERE%01-languages.php"
if errorlevel 1 goto fail
echo Step 3 of 3: content, photos, header and footer
%WP% eval-file "%HERE%02-content.php"
if errorlevel 1 goto fail
echo Done. Open http://polishabroad.test/en/
exit /b 0
:missing
echo WP-CLI was not found. Install it or put wp-cli.phar in this folder, then run this again.
exit /b 1
:nosite
echo No WordPress site found here. Run this from C:\laragon\www\polishabroad
exit /b 1
:fail
echo Setup stopped. See the message above.
exit /b 1
