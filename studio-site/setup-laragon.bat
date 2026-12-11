@echo off
rem Run from the WordPress site folder, e.g. C:\laragon\www\polishabroad
set HERE=%~dp0
where wp >nul 2>nul && (set WP=wp) || (set WP=php wp-cli.phar)
%WP% eval-file "%HERE%00-apply-harbour.php" || goto :fail
%WP% eval-file "%HERE%01-languages.php" || goto :fail
%WP% eval-file "%HERE%02-content.php" || goto :fail
echo Done. Open http://polishabroad.test/en/
goto :eof
:fail
echo Setup stopped. See the message above.
exit /b 1
