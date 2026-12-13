Set WshShell = CreateObject("WScript.Shell")
Set fso = CreateObject("Scripting.FileSystemObject")
projectDir = fso.GetParentFolderName(WScript.ScriptFullName)
batchFile = projectDir & "\scripts\run_background.bat"

' Jalankan background tanpa jendela konsol hitam (0 = hidden, False = async)
cmd = "cmd.exe /c " & Chr(34) & Chr(34) & batchFile & Chr(34) & Chr(34)
WshShell.Run cmd, 0, False


