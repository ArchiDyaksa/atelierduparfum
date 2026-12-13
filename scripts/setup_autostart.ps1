$ErrorActionPreference = "Stop"

$projectDir = "E:\my-fragrance-wardrobe"
$vbsStartPath = Join-Path $projectDir "start_background.vbs"
$vbsOpenPath = Join-Path $projectDir "open_app.vbs"

$wshShell = New-Object -ComObject WScript.Shell

# 1. Buat Shortcut di Windows Startup (Auto-start saat Windows menyala)
$startupFolder = [Environment]::GetFolderPath('Startup')
$startupShortcutPath = Join-Path $startupFolder "MyFragranceWardrobe_AutoStart.lnk"

$startupShortcut = $wshShell.CreateShortcut($startupShortcutPath)
$startupShortcut.TargetPath = "wscript.exe"
$startupShortcut.Arguments = '"{0}"' -f $vbsStartPath
$startupShortcut.WorkingDirectory = $projectDir
$startupShortcut.Description = "Auto-start Laravel server My Fragrance Wardrobe di background"
$startupShortcut.Save()
Write-Host "[OK] Shortcut Startup berhasil dibuat: $startupShortcutPath"

# 2. Buat Shortcut di Desktop untuk akses cepat
$desktopFolder = [Environment]::GetFolderPath('Desktop')
$desktopShortcutPath = Join-Path $desktopFolder "My Fragrance Wardrobe.lnk"

$desktopShortcut = $wshShell.CreateShortcut($desktopShortcutPath)
$desktopShortcut.TargetPath = "wscript.exe"
$desktopShortcut.Arguments = '"{0}"' -f $vbsOpenPath
$desktopShortcut.WorkingDirectory = $projectDir
$desktopShortcut.Description = "Buka aplikasi My Fragrance Wardrobe"
$desktopShortcut.IconLocation = "$env:SystemRoot\System32\shell32.dll,14"
$desktopShortcut.Save()
Write-Host "[OK] Shortcut Desktop berhasil dibuat: $desktopShortcutPath"

# 3. Jalankan server di background sekarang juga (detached via WMI)
Write-Host "Memulai server di latar belakang..."
$procClass = [wmiclass]"Win32_Process"
$res = $procClass.Create('wscript.exe "' + $vbsStartPath + '"', $projectDir)
if ($res.ReturnValue -ne 0) {
    Write-Warning "Gagal memulai lewat WMI, mencoba Start-Process..."
    Start-Process -FilePath "wscript.exe" -ArgumentList ('"{0}"' -f $vbsStartPath) -WorkingDirectory $projectDir
}

# Tunggu sebentar untuk memastikan server mulai listen
Start-Sleep -Seconds 3


# 4. Tes koneksi ke http://localhost:8000
try {
    $response = Invoke-WebRequest -Uri "http://localhost:8000" -UseBasicParsing -TimeoutSec 5
    Write-Host "[OK] Server Laravel berhasil aktif di http://localhost:8000 (Status: $($response.StatusCode))"
} catch {
    Write-Host "Server sedang inisialisasi di background. Silakan buka http://localhost:8000 di browser."
}
