@echo off
echo Deploying Career Advisor to GitHub...

REM Initialize git repository if not already done
if not exist .git (
    git init
    echo Git repository initialized.
)

REM Add all files
git add .

REM Commit changes
set /p commit_message="Enter commit message (or press Enter for default): "
if "%commit_message%"=="" set commit_message="Deploy Career Advisor - AI-powered career guidance platform"

git commit -m "%commit_message%"

REM Add remote origin if not already added
git remote get-url origin >nul 2>&1
if errorlevel 1 (
    git remote add origin https://github.com/PAVAN2627/CareerAdvisor.git
    echo Remote origin added.
)

REM Push to GitHub
git branch -M main
git push -u origin main

echo.
echo ✅ Successfully deployed to GitHub!
echo 📂 Repository: https://github.com/PAVAN2627/CareerAdvisor
echo.
pause