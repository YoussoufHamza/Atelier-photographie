param([string] $Php = 'php')

$ErrorActionPreference = 'Stop'
$first = Read-Host 'Mot de passe administrateur' -AsSecureString
$second = Read-Host 'Confirmer le mot de passe' -AsSecureString
$firstPtr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($first)
$secondPtr = [IntPtr]::Zero
$previousEncoding = $OutputEncoding
try {
    $secondPtr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($second)
    $plain = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($firstPtr)
    $confirmation = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($secondPtr)
    if ($plain -cne $confirmation) { throw 'Les deux saisies sont differentes.' }
    $OutputEncoding = [Text.UTF8Encoding]::new($false, $true)
    $plain | & $Php (Join-Path $PSScriptRoot 'configurer-admin.php')
    if ($LASTEXITCODE -ne 0) { throw 'La mise a jour a echoue.' }
}
finally {
    $plain = $null
    $confirmation = $null
    $OutputEncoding = $previousEncoding
    [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($firstPtr)
    if ($secondPtr -ne [IntPtr]::Zero) {
        [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($secondPtr)
    }
    $first.Dispose()
    $second.Dispose()
}
