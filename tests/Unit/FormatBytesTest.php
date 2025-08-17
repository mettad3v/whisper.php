<?php

declare(strict_types=1);

use Codewithkyrian\Whisper\DownloadProgressRenderer;

it('formats bytes less than 1 KB as B', function () {
    expect(DownloadProgressRenderer::formatBytes(500))->toBe('500.00 B');
});

it('formats zero bytes', function () {
    expect(DownloadProgressRenderer::formatBytes(0))->toBe('0.00 B');
});

it('keeps 1023 as bytes', function () {
    expect(DownloadProgressRenderer::formatBytes(1023))->toBe('1023.00 B');
});

it('converts 1024 to 1.00 KB', function () {
    expect(DownloadProgressRenderer::formatBytes(1024))->toBe('1.00 KB');
});

it('formats fractional KB values', function () {
    expect(DownloadProgressRenderer::formatBytes(1536))->toBe('1.50 KB');
});

it('formats 1 MB correctly', function () {
    expect(DownloadProgressRenderer::formatBytes(1048576))->toBe('1.00 MB');
});

it('formats GB correctly', function () {
    expect(DownloadProgressRenderer::formatBytes(3221225472))->toBe('3.00 GB');
});

it('formats 1 TB correctly', function () {
    expect(DownloadProgressRenderer::formatBytes(1099511627776))->toBe('1.00 TB');
});

it('caps units at TB for very large numbers', function () {
    expect(DownloadProgressRenderer::formatBytes(1125899906842624))->toBe('1024.00 TB');
});

it('handles negative numbers (keeps sign and unit)', function () {
    expect(DownloadProgressRenderer::formatBytes(-500))->toBe('-500.00 B');
});
