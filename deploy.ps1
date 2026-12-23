# ==============================================================================
# RakuTex BD — 1-Click Automated FTP Deployment Script
# Fast, secure upload directly to public_html on rakutex.com
# ==============================================================================

param (
    [switch]$All,
    [switch]$CssOnly,
    [switch]$StagingTheme
)

$configFile = Join-Path $PSScriptRoot "ftp-credentials.json"

if (-not (Test-Path $configFile)) {
    Write-Host ""
    Write-Host " [!] Configuration file 'ftp-credentials.json' not found." -ForegroundColor Yellow
    Write-Host "     Please create it in this folder with the following format:" -ForegroundColor Yellow
    Write-Host @"
{
    "host": "rakutex.com",
    "user": "deploy@rakutex.com",
    "pass": "YOUR_FTP_PASSWORD_HERE"
}
"@ -ForegroundColor Cyan
    Write-Host ""
    exit 1
}

$config = Get-Content $configFile -Raw | ConvertFrom-Json
$ftpHost = $config.host.TrimEnd('/')
$ftpUser = $config.user
$ftpPass = $config.pass

# Auto-detect remote base directory (whether account lands in /home/user or /home/user/public_html)
$remoteBase = ""
try {
    $checkReq = [System.Net.FtpWebRequest]::Create("ftp://$ftpHost/public_html")
    $checkReq.Method = [System.Net.WebRequestMethods+Ftp]::ListDirectory
    $checkReq.Credentials = New-Object System.Net.NetworkCredential($ftpUser, $ftpPass)
    $checkResp = $checkReq.GetResponse()
    $checkResp.Close()
    $remoteBase = "public_html/"
}
catch {
    $remoteBase = ""
}

function Ensure-FtpDirectory {
    param (
        [string]$RemoteDir
    )
    if ([string]::IsNullOrWhiteSpace($RemoteDir)) { return }
    $parts = $RemoteDir.Trim('/').Split('/')
    $current = ""
    foreach ($p in $parts) {
        $current = if ($current) { "$current/$p" } else { $p }
        try {
            $mkReq = [System.Net.FtpWebRequest]::Create("ftp://$ftpHost/$current")
            $mkReq.Method = [System.Net.WebRequestMethods+Ftp]::MakeDirectory
            $mkReq.Credentials = New-Object System.Net.NetworkCredential($ftpUser, $ftpPass)
            $mkResp = $mkReq.GetResponse()
            $mkResp.Close()
        }
        catch {
            # Directory already exists or cannot create
        }
    }
}

function Upload-FtpFile {
    param (
        [string]$LocalPath,
        [string]$RemotePath
    )

    $fullRemotePath = ($remoteBase + $RemotePath).Replace('\', '/')
    $remoteDir = [System.IO.Path]::GetDirectoryName($fullRemotePath).Replace('\', '/')
    if ($remoteDir) {
        Ensure-FtpDirectory -RemoteDir $remoteDir
    }

    $remoteUri = "ftp://$ftpHost/$fullRemotePath"
    $req = [System.Net.FtpWebRequest]::Create($remoteUri)
    $req.Method = [System.Net.WebRequestMethods+Ftp]::UploadFile
    $req.Credentials = New-Object System.Net.NetworkCredential($ftpUser, $ftpPass)
    $req.UseBinary = $true
    $req.KeepAlive = $false
    $req.Timeout = 20000

    try {
        $bytes = [System.IO.File]::ReadAllBytes($LocalPath)
        $req.ContentLength = $bytes.Length
        $stream = $req.GetRequestStream()
        $stream.Write($bytes, 0, $bytes.Length)
        $stream.Close()
        $resp = $req.GetResponse()
        $resp.Close()
        Write-Host "  [OK] Uploaded: $RemotePath" -ForegroundColor Green
    }
    catch {
        Write-Host "  [FAIL] Could not upload $RemotePath - $($_.Exception.Message)" -ForegroundColor Red
    }
}

Write-Host "=== RakuTex BD Deployment Started ===" -ForegroundColor Cyan
Write-Host "Target Server : $ftpHost" -ForegroundColor Gray
Write-Host "User          : $ftpUser" -ForegroundColor Gray
Write-Host "Target Folder : $($remoteBase)" -ForegroundColor Gray
Write-Host ""

# Clean up accidental root files if user uploaded to /home/rakuadmn directly
if ($remoteBase -eq "public_html/") {
    foreach ($stray in @("index.html", "send-inquiry.php", ".htaccess")) {
        try {
            $delReq = [System.Net.FtpWebRequest]::Create("ftp://$ftpHost/$stray")
            $delReq.Method = [System.Net.WebRequestMethods+Ftp]::DeleteFile
            $delReq.Credentials = New-Object System.Net.NetworkCredential($ftpUser, $ftpPass)
            $delResp = $delReq.GetResponse()
            $delResp.Close()
        }
        catch {}
    }
}

if ($StagingTheme) {
    $themeRoot = Join-Path $PSScriptRoot "wp\wp-content\themes\rakutex"
    if (-not (Test-Path $themeRoot)) {
        Write-Host "  [FAIL] Theme folder not found at $themeRoot" -ForegroundColor Red
        exit 1
    }
    Write-Host "Uploading WordPress theme 'rakutex' to staging.rakutex.com..." -ForegroundColor Yellow
    # Deploy directly to /staging.rakutex.com/wp-content/themes/rakutex/
    $savedBase = $remoteBase
    $remoteBase = "staging.rakutex.com/wp-content/themes/rakutex/"
    $files = Get-ChildItem -Path $themeRoot -Recurse -File | Where-Object {
        $_.FullName -notmatch "(\.git|\.DS_Store)"
    }
    foreach ($f in $files) {
        $rel = $f.FullName.Substring($themeRoot.Length + 1).Replace('\', '/')
        Upload-FtpFile -LocalPath $f.FullName -RemotePath $rel
    }
    $remoteBase = $savedBase
}
elseif ($CssOnly) {
    Write-Host "Uploading latest stylesheet..." -ForegroundColor Yellow
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\css\style.css" -RemotePath "assets/css/style.css"
}
elseif ($All) {
    Write-Host "Uploading all website files..." -ForegroundColor Yellow
    $files = Get-ChildItem -Path $PSScriptRoot -Recurse -File | Where-Object {
        $_.FullName -notmatch "(\.git|\.zip|ftp-credentials|deploy\.ps1)"
    }
    foreach ($f in $files) {
        $rel = $f.FullName.Substring($PSScriptRoot.Length + 1).Replace('\', '/')
        Upload-FtpFile -LocalPath $f.FullName -RemotePath $rel
    }
}
else {
    Write-Host "Uploading core application files (Fast Deploy)..." -ForegroundColor Yellow
    Upload-FtpFile -LocalPath "$PSScriptRoot\index.html" -RemotePath "index.html"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\css\style.css" -RemotePath "assets/css/style.css"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\js\main.js" -RemotePath "assets/js/main.js"
    Upload-FtpFile -LocalPath "$PSScriptRoot\send-inquiry.php" -RemotePath "send-inquiry.php"
    Upload-FtpFile -LocalPath "$PSScriptRoot\.htaccess" -RemotePath ".htaccess"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\images\about-factory.jpg" -RemotePath "assets/images/about-factory.jpg"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\images\logo.png" -RemotePath "assets/images/logo.png"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\images\logo-gold.png" -RemotePath "assets/images/logo-gold.png"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\images\logo-white.png" -RemotePath "assets/images/logo-white.png"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\images\logo.svg" -RemotePath "assets/images/logo.svg"
    Upload-FtpFile -LocalPath "$PSScriptRoot\assets\images\logo-white.svg" -RemotePath "assets/images/logo-white.svg"
}

Write-Host ""
Write-Host "=== Deployment Complete! ===" -ForegroundColor Cyan
Write-Host "Visit https://rakutex.com and hard-refresh (Ctrl + F5)" -ForegroundColor Green
