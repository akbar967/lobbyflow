<?php

use App\Services\GeminiService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

uses(TestCase::class);

test('gemini service generates structured executive summary from statistics', function () {
    $service = new GeminiService;

    $stats = [
        'total' => 45,
        'inside' => 5,
        'checked_out' => 40,
        'top_instansi' => 'PT Telkom Indonesia',
        'top_host' => 'Budi Santoso',
    ];

    $summary = $service->generateExecutiveSummary($stats, '2026-11');

    expect($summary)->toHaveKeys([
        'headline',
        'traffic_analysis',
        'corporate_pattern',
        'security_compliance',
        'recommendation',
    ])
        ->and($summary['headline'])->not->toBeEmpty()
        ->and($summary['traffic_analysis'])->toContain('45');
});

test('gemini service parses mocked Gemini API response and falls back on error', function () {
    config()->set('services.google.gemini_key', 'fake-test-key');

    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response([
            'candidates' => [
                [
                    'content' => [
                        'parts' => [
                            [
                                'text' => json_encode([
                                    'headline' => 'Ringkasan AI Live Test',
                                    'traffic_analysis' => 'Trafik tinggi.',
                                    'corporate_pattern' => 'Mitra dominan.',
                                    'security_compliance' => 'Kepatuhan 100%.',
                                    'recommendation' => 'Pertahankan kualitas.',
                                ]),
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $service = new GeminiService;
    $summary = $service->generateExecutiveSummary([
        'total' => 10,
        'inside' => 0,
        'checked_out' => 10,
        'top_instansi' => 'PT Uji',
        'top_host' => 'Budi',
    ], '2026-12');

    expect($summary['headline'])->toBe('Ringkasan AI Live Test');

    // Simulate API failure -> fallback to local summary
    Http::fake([
        'generativelanguage.googleapis.com/*' => Http::response('Server Error', 500),
    ]);

    $fallback = $service->generateExecutiveSummary([
        'total' => 10,
        'inside' => 2,
        'checked_out' => 8,
        'top_instansi' => 'PT Uji',
        'top_host' => 'Budi',
    ], '2026-12');

    expect($fallback['headline'])->not->toBeEmpty();
});
