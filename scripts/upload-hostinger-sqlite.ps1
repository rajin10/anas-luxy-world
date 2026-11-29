[CmdletBinding()]
param(
    [Parameter(Mandatory = $true)]
    [ValidateNotNullOrEmpty()]
    [string] $SshHost,

    [Parameter(Mandatory = $true)]
    [ValidateRange(1, 65535)]
    [int] $SshPort,

    [ValidatePattern('^[a-zA-Z0-9_-]+$')]
    [string] $SshUser = 'u211110523',

    [ValidatePattern('^/home/[a-zA-Z0-9._-]+/domains/rajin\.deshmaya\.com/\.private/database\.sqlite$')]
    [string] $RemoteDatabasePath = '/home/u211110523/domains/rajin.deshmaya.com/.private/database.sqlite'
)

$ErrorActionPreference = 'Stop'

$localDatabase = Join-Path $PSScriptRoot '..\database\database.sqlite'
if (-not (Test-Path -LiteralPath $localDatabase -PathType Leaf)) {
    throw "Local SQLite database not found: $localDatabase"
}

$localDatabase = (Resolve-Path -LiteralPath $localDatabase).Path
$remote = "$SshUser@$SshHost"
$temporaryPath = "$RemoteDatabasePath.uploading"
$remoteDirectory = $RemoteDatabasePath.Substring(0, $RemoteDatabasePath.LastIndexOf('/'))
$ssh = (Get-Command ssh -ErrorAction Stop).Source
$scp = (Get-Command scp -ErrorAction Stop).Source

$preflight = "if [ -e '$RemoteDatabasePath' ] || [ -e '$temporaryPath' ]; then exit 31; fi; mkdir -p '$remoteDirectory'"
& $ssh -o BatchMode=yes -o ConnectTimeout=20 -p $SshPort $remote $preflight
if ($LASTEXITCODE -ne 0) {
    throw 'SSH preflight failed, or a database/partial upload already exists. No remote database was overwritten.'
}

& $scp -o BatchMode=yes -o ConnectTimeout=20 -P $SshPort $localDatabase "${remote}:$temporaryPath"
if ($LASTEXITCODE -ne 0) {
    throw 'SQLite upload failed. Check SSH access and remove only the known .uploading file before retrying.'
}

$localHash = (Get-FileHash -LiteralPath $localDatabase -Algorithm SHA256).Hash.ToLowerInvariant()
$verifyTemporary = "set -eu; test -s '$temporaryPath'; sha256sum '$temporaryPath'"
$temporaryHashOutput = & $ssh -o BatchMode=yes -o ConnectTimeout=20 -p $SshPort $remote $verifyTemporary
if ($LASTEXITCODE -ne 0) {
    throw 'Could not verify the uploaded SQLite file.'
}

$temporaryHash = (($temporaryHashOutput -join ' ') -split '\s+')[0].ToLowerInvariant()
if ($temporaryHash -ne $localHash) {
    throw 'The uploaded SQLite database hash does not match; the live database was not replaced.'
}

$finalize = "set -eu; test ! -e '$RemoteDatabasePath'; mv '$temporaryPath' '$RemoteDatabasePath'; chmod 600 '$RemoteDatabasePath'; sha256sum '$RemoteDatabasePath'"
$remoteHashOutput = & $ssh -o BatchMode=yes -o ConnectTimeout=20 -p $SshPort $remote $finalize
if ($LASTEXITCODE -ne 0) {
    throw 'Could not atomically install the verified SQLite file on Hostinger.'
}

$remoteHash = (($remoteHashOutput -join ' ') -split '\s+')[0].ToLowerInvariant()
if ($remoteHash -ne $localHash) {
    throw 'The installed SQLite database hash does not match the local file.'
}

Write-Output 'SQLite database uploaded outside public_html and verified by SHA-256.'
