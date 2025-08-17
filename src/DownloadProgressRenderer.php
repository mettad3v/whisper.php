<?php

declare(strict_types=1);

namespace Codewithkyrian\Whisper;

class DownloadProgressRenderer
{
    /**
     * Format bytes into a human-readable string with appropriate units.
     */
    public static function formatBytes(float $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        $negative = $bytes < 0;
        $bytes = abs($bytes);

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        $result = sprintf('%.2f %s', $bytes, $units[$i]);

        return $negative ? "-{$result}" : $result;
    }

    /**
     * Render a one-line progress bar string.
     * $startTime is epoch seconds when download started (used for speed).
     */
    public static function render(float $downloaded, float $total, int $barLength = 40, ?float $startTime = null): string
    {
        if ($total <= 0) {
            $percent = 0.0;
        } else {
            $percent = $downloaded / $total;
            $percent = max(0.0, min(1.0, $percent));
        }

        $filled = (int) round($barLength * $percent);
        $bar = str_repeat('█', $filled).str_repeat('░', $barLength - $filled);

        $percentText = sprintf('%6.2f%%', $percent * 100);
        $sizeText = sprintf('%s / %s', self::formatBytes($downloaded), self::formatBytes($total));

        $extras = '';
        if ($startTime !== null && $downloaded > 0) {
            $elapsed = max(0.001, microtime(true) - $startTime);
            // bytes per second
            $speed = $downloaded / $elapsed;
            $speedText = sprintf('%s/s', self::formatBytes($speed));
            $eta = $speed > 0 && $total > $downloaded ? (int) round(($total - $downloaded) / $speed) : 0;
            $extras = sprintf(' %s, %ds left', $speedText, $eta);
        }

        return sprintf("\r[%s] %s %s%s", $bar, $percentText, $sizeText, $extras);
    }
}
