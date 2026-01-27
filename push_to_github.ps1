<#
Simple push helper for Windows PowerShell.
Usage: Run from project root (C:\xampp\htdocs) as a normal user.
It will attempt to install Git via winget if missing, initialize the repo, commit, add remote and push.
You will still need to provide GitHub credentials (PAT) when prompted for HTTPS or set up SSH keys.
#>

param(
    [string]$RemoteUrl
)

function Fail($msg){ Write-Host "ERROR: $msg" -ForegroundColor Red; exit 1 }

Write-Host "Running push_to_github.ps1 in $PWD"

if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
    Write-Host "Git not found. Attempting to install via winget..." -ForegroundColor Yellow
    try {
        winget install --id Git.Git -e --source winget -h
    } catch {
        Write-Host "winget install failed or winget not available. Please install Git manually from https://git-scm.com/download/win" -ForegroundColor Yellow
    }
}

if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
    Fail "Git is still not available. Install Git and re-run this script."
}

if (-not (Test-Path .git)) {
    git init
    Write-Host "Initialized git repository"
} else {
    Write-Host "Existing git repository detected"
}

git checkout -B modular-version

git add .
try { git commit -m "Modularize includes, add docs and tests" } catch { Write-Host "No changes to commit or commit failed." -ForegroundColor Yellow }

if (-not $RemoteUrl) {
    $RemoteUrl = Read-Host "Enter remote repository URL (HTTPS or SSH). Example: https://github.com/USERNAME/REPO.git"
}

if (-not $RemoteUrl) { Fail "No remote URL provided. Aborting." }

try {
    git remote remove origin 2>$null
} catch { }

git remote add origin $RemoteUrl

Write-Host "Pushing branch 'modular-version' to remote origin..."
try {
    git push -u origin modular-version
    Write-Host "Push completed." -ForegroundColor Green
} catch {
    Write-Host "Push failed. Common reasons: authentication required, remote doesn't exist, network issues." -ForegroundColor Red
    Write-Host "If using HTTPS you'll need to enter GitHub credentials or a Personal Access Token (PAT)." -ForegroundColor Yellow
    Write-Host "If you prefer, create the remote repo on GitHub first and re-run this script." -ForegroundColor Yellow
}
