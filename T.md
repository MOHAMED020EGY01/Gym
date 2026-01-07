$rootPath = (Get-Location).Path

$foldersToScan = @(
    'app', 'bootstrap', 'config', 'database','lang'
    'resources', 'routes', 'public'
)

$allowedExtensions = @(
    '.php', '.blade.php', '.js', '.css', '.html'
)

$excludedFiles = @('package-lock.json')

function Get-LineCount {
    param([string]$FilePath)
    
    try {
        $content = Get-Content -Path $FilePath -Raw -ErrorAction Stop
        if ($null -eq $content) { return 0 }
        return ($content -split "`n").Length
    }
    catch {
        return 0
    }
}

function Process-File {
    param([System.IO.FileInfo]$File)

    if ($File.Name -in $excludedFiles) { return }

    $ext = if ($File.Name -like "*.blade.php") { ".blade.php" } else { $File.Extension.ToLower() }

    if ($ext -notin $allowedExtensions) { return }

    $lines = Get-LineCount -FilePath $File.FullName
    
    if ($stats.ContainsKey($ext)) {
        $stats[$ext] += $lines
    } else {
        $stats[$ext] = $lines
    }
}

$stats = @{}

foreach ($folder in $foldersToScan) {
    $fullPath = Join-Path $rootPath $folder
    if (Test-Path $fullPath) {
        Get-ChildItem -Path $fullPath -Recurse -File | ForEach-Object { Process-File $_ }
    }
}

Get-ChildItem -Path $rootPath -File | ForEach-Object { Process-File $_ }

$totalLines = ($stats.Values | Measure-Object -Sum).Sum
$stats[".total"] = $totalLines

$stats.GetEnumerator() | Sort-Object Name | ForEach-Object {
    $ext = $_.Key.PadRight(12)
    $lines = $_.Value.ToString().PadLeft(8)
    if ($_.Key -eq ".total") {
        Write-Host "$ext : $lines" -ForegroundColor Green
    } else {
        Write-Host "$ext : $lines"
    }
}

$stats | ConvertTo-Json -Compress
