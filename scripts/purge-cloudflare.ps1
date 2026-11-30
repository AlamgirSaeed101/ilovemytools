# Empty Cloudflare's cache for ilovemytools.store (Windows PowerShell version of purge-cloudflare.sh).
#
#   .\scripts\purge-cloudflare.ps1                    purge everything
#   .\scripts\purge-cloudflare.ps1 /merge-pdf /guides purge only these URLs (batches of 30),
#                                                     always plus /sitemap.xml and /llms.txt
#
# Reads CF_API_TOKEN and CF_ZONE_ID from the environment, or from the project's .env file.
# The token is never printed.
param([Parameter(ValueFromRemainingArguments = $true)][string[]] $Urls)
$ErrorActionPreference = 'Stop'
$Site = 'https://ilovemytools.store'
$Root = Split-Path -Parent $PSScriptRoot

function Read-EnvValue([string] $Name) {
    $file = Join-Path $Root '.env'
    if (-not (Test-Path $file)) { return '' }
    $line = Get-Content $file | Where-Object { $_ -match "^\s*$Name\s*=" } | Select-Object -Last 1
    if (-not $line) { return '' }
    return ($line -replace "^\s*$Name\s*=\s*", '').Trim().Trim('"', "'")
}

$token = $env:CF_API_TOKEN; if (-not $token) { $token = Read-EnvValue 'CF_API_TOKEN' }
$zone = $env:CF_ZONE_ID; if (-not $zone) { $zone = Read-EnvValue 'CF_ZONE_ID' }
$missing = @(); if (-not $token) { $missing += 'CF_API_TOKEN' }; if (-not $zone) { $missing += 'CF_ZONE_ID' }
if ($missing.Count -gt 0) {
    Write-Error "$($missing -join ', ') not set. Add it to the environment or to $Root\.env (see .env.example)."
    exit 2
}

function Invoke-Purge([hashtable] $Body) {
    try {
        $r = Invoke-RestMethod -Method Post -Uri "https://api.cloudflare.com/client/v4/zones/$zone/purge_cache" `
            -Headers @{ Authorization = "Bearer $token" } -ContentType 'application/json' -Body ($Body | ConvertTo-Json -Compress)
    } catch {
        Write-Error "Cloudflare refused the purge: $($_.Exception.Message) $($_.ErrorDetails.Message)"
        exit 1
    }
    if (-not $r.success) {
        Write-Error "Cloudflare refused the purge: $($r | ConvertTo-Json -Compress -Depth 5)"
        exit 1
    }
}

if (-not $Urls -or $Urls.Count -eq 0) {
    Invoke-Purge @{ purge_everything = $true }
    Write-Output 'Cloudflare cache purged (everything).'
    exit 0
}

$list = New-Object System.Collections.Generic.List[string]
foreach ($u in @($Urls + '/sitemap.xml' + '/llms.txt')) {
    if ($u -notmatch '^https?://') { $u = $Site + '/' + $u.TrimStart('/') }
    if (-not $list.Contains($u)) { $list.Add($u) }
}
for ($i = 0; $i -lt $list.Count; $i += 30) {
    $batch = $list.GetRange($i, [Math]::Min(30, $list.Count - $i))
    Invoke-Purge @{ files = @($batch) }
}
Write-Output "Cloudflare cache purged for $($list.Count) URL(s)."
