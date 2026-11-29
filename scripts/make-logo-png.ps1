Add-Type -AssemblyName System.Drawing

$srcPath = "C:\Users\Tiago\.gemini\antigravity\brain\6959d260-9b92-4745-950e-2593a58d3351\.user_uploaded\media_1795971220002_6241f987.jpg"
$outDir  = Join-Path $PSScriptRoot "..\public\images"
$outPath = Join-Path $outDir "rangers-logo.png"

New-Item -ItemType Directory -Force -Path $outDir | Out-Null

$orig = [System.Drawing.Bitmap]::FromFile($srcPath)
$w = $orig.Width
$h = $orig.Height
$bmp = New-Object System.Drawing.Bitmap($w, $h, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
$g = [System.Drawing.Graphics]::FromImage($bmp)
$g.DrawImage($orig, 0, 0, $w, $h)
$g.Dispose()
$orig.Dispose()

# Flood-fill a partir das bordas para remover apenas o fundo branco externo (preservando as letras)
$visited = New-Object 'bool[,]' $w, $h
$queue = New-Object 'System.Collections.Generic.Queue[System.Drawing.Point]'

for ($x = 0; $x -lt $w; $x++) {
    $queue.Enqueue([System.Drawing.Point]::new($x, 0))
    $queue.Enqueue([System.Drawing.Point]::new($x, $h - 1))
}
for ($y = 0; $y -lt $h; $y++) {
    $queue.Enqueue([System.Drawing.Point]::new(0, $y))
    $queue.Enqueue([System.Drawing.Point]::new($w - 1, $y))
}

while ($queue.Count -gt 0) {
    $p = $queue.Dequeue()
    if ($p.X -lt 0 -or $p.X -ge $w -or $p.Y -lt 0 -or $p.Y -ge $h) { continue }
    if ($visited[$p.X, $p.Y]) { continue }
    $visited[$p.X, $p.Y] = $true

    $c = $bmp.GetPixel($p.X, $p.Y)
    $brightness = ($c.R + $c.G + $c.B) / 3.0

    if ($brightness -ge 235) {
        $bmp.SetPixel($p.X, $p.Y, [System.Drawing.Color]::FromArgb(0, 0, 0, 0))
        $queue.Enqueue([System.Drawing.Point]::new($p.X + 1, $p.Y))
        $queue.Enqueue([System.Drawing.Point]::new($p.X - 1, $p.Y))
        $queue.Enqueue([System.Drawing.Point]::new($p.X, $p.Y + 1))
        $queue.Enqueue([System.Drawing.Point]::new($p.X, $p.Y - 1))
    } elseif ($brightness -ge 190) {
        # Suaviza a borda clara (anti-aliasing)
        $alpha = [int]([Math]::Max(0, [Math]::Min(255, (235 - $brightness) * 5.6)))
        $bmp.SetPixel($p.X, $p.Y, [System.Drawing.Color]::FromArgb($alpha, $c.R, $c.G, $c.B))
    }
}

# Recorta as margens transparentes extras para encaixar perfeito na navbar
$minX = $w; $minY = $h; $maxX = 0; $maxY = 0
for ($y = 0; $y -lt $h; $y++) {
    for ($x = 0; $x -lt $w; $x++) {
        if ($bmp.GetPixel($x, $y).A -gt 15) {
            if ($x -lt $minX) { $minX = $x }
            if ($x -gt $maxX) { $maxX = $x }
            if ($y -lt $minY) { $minY = $y }
            if ($y -gt $maxY) { $maxY = $y }
        }
    }
}

$cropW = [Math]::Max(1, $maxX - $minX + 1)
$cropH = [Math]::Max(1, $maxY - $minY + 1)
$rect = New-Object System.Drawing.Rectangle($minX, $minY, $cropW, $cropH)
$cropped = $bmp.Clone($rect, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
$cropped.Save($outPath, [System.Drawing.Imaging.ImageFormat]::Png)

$cropped.Dispose()
$bmp.Dispose()

Write-Host "PNG transparente criado com sucesso em: $outPath" -ForegroundColor Green
