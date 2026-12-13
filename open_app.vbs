Set WshShell = CreateObject("WScript.Shell")
Set fso = CreateObject("Scripting.FileSystemObject")
projectDir = fso.GetParentFolderName(WScript.ScriptFullName)
batchFile = projectDir & "\scripts\run_background.bat"

' Pastikan server Laravel aktif di background tanpa jendela hitam
cmd = "cmd.exe /c " & Chr(34) & Chr(34) & batchFile & Chr(34) & Chr(34)
WshShell.Run cmd, 0, False

' Tunggu 1 detik agar server siap, lalu buka browser ke aplikasi
WScript.Sleep 1000
WshShell.Run "http://localhost:8000"
