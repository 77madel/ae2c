@echo off
echo ========================================
echo RESTAURATION BASE DE DONNEES
echo ========================================
echo.

REM Chemin vers MySQL Laragon (ajustez selon votre version)
set MYSQL_PATH=C:\laragon\bin\mysql\mysql-8.0.30\bin\mysql.exe
set MYSQLDUMP_PATH=C:\laragon\bin\mysql\mysql-8.0.30\bin\mysqldump.exe

REM Configuration
set DB_NAME=myluc2
set BACKUP_FILE=public\demo.sql

echo 1. Restauration depuis %BACKUP_FILE%...
%MYSQL_PATH% -u root %DB_NAME% < %BACKUP_FILE%

if %ERRORLEVEL% EQU 0 (
    echo [OK] Base de donnees restauree avec succes !
    echo.
    echo 2. Execution des migrations...
    php artisan migrate --force
    echo.
    echo 3. Creation des forums...
    php artisan forum:create-for-courses
    echo.
    echo 4. Creation des sous-forums...
    php artisan forum:create-subforums
    echo.
    echo 5. Creation des tags...
    php artisan forum:create-tags
    echo.
    echo ========================================
    echo RESTAURATION TERMINEE !
    echo ========================================
) else (
    echo [ERREUR] Echec de la restauration
    echo.
    echo Restaurez manuellement via HeidiSQL:
    echo 1. Ouvrir Laragon - Database - HeidiSQL
    echo 2. Selectionner base myluc2
    echo 3. Fichier - Executer fichier SQL
    echo 4. Choisir public\demo.sql
)

pause


