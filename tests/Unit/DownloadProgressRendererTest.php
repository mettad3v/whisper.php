<?php

declare(strict_types=1);

use Codewithkyrian\Whisper\DownloadProgressRenderer;

it('formats bytes appropriately', function () {
    expect(DownloadProgressRenderer::formatBytes(500))->toBe('500.00 B')
        ->and(DownloadProgressRenderer::formatBytes(1024))->toBe('1.00 KB')
        ->and(DownloadProgressRenderer::formatBytes(1048576))->toBe('1.00 MB')
        ->and(DownloadProgressRenderer::formatBytes(1125899906842624))->toBe('1024.00 TB');
});

it('renders empty progress (0 total) without division by zero', function () {
    $line = DownloadProgressRenderer::render(0, 0, 10);
    expect($line)->toContain('0.00%')
        ->and($line)->toContain('0.00 B / 0.00 B');
});

it('renders half progress correctly', function () {
    $line = DownloadProgressRenderer::render(512, 1024, 10);
    expect($line)->toContain('50.00%')
        ->and($line)->toContain('[' . str_repeat('█', 5));
});

it('includes speed and eta when start time provided', function () {
    $start = microtime(true) - 2.0;
    $line = DownloadProgressRenderer::render(2048, 8192, 10, $start);

    // regex: ends with "Ns left" where N is digits
    // still assert speed is present
    expect($line)->toMatch('/\d+s left$/')
        ->and($line)->toContain('/s')
        ->and($line)->toContain('%');

});
