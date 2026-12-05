@echo off
REM ==========================================================
REM  Downloads the free Unsplash house photos into public\images
REM  Double-click this file once (needs internet).
REM  Photos: unsplash.com/license (free to use, no permission needed)
REM ==========================================================
cd /d "%~dp0"
if not exist public\images mkdir public\images
set U=https://images.unsplash.com/photo-
set Q=?auto=format^&fit=crop^&w=1600^&q=70^&fm=jpg
curl -L -o public\images\hero-bg.jpg  "%U%1512917774080-9991f1c4c750%Q%"
curl -L -o public\images\hero-1.jpg   "%U%1600585154340-be6161a56a0c%Q%"
curl -L -o public\images\hero-2.jpg   "%U%1600607687939-ce8a6c25118c%Q%"
curl -L -o public\images\hero-3.jpg   "%U%1564013799919-ab600027ffc6%Q%"
curl -L -o public\images\listings.jpg "%U%1613490493576-7fde63acd811%Q%"
curl -L -o public\images\my.jpg       "%U%1570129477492-45c003edd2be%Q%"
curl -L -o public\images\add.jpg      "%U%1580587771525-78b9dba3b914%Q%"
curl -L -o public\images\edit.jpg     "%U%1600566753190-17f0baa2a6c3%Q%"
curl -L -o public\images\login.jpg    "%U%1568605114967-8130f3a36994%Q%"
curl -L -o public\images\register.jpg "%U%1600596542815-ffad4c1539a9%Q%"
echo.
echo Done. 10 photos saved in public\images
pause
