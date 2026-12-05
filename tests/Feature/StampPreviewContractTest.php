<?php

use LBHurtado\XChange\Services\Stamp\StampCatalog;

it('renders every Stamp shown in the Payout picker through the browser preview endpoint', function (): void {
    $slots = [
        'brand' => 'Pay Code',
        'tagline' => 'A thoughtful payment',
        'amount' => '₱1,000.00',
        'recipient' => 'For Amelia',
        'purpose' => 'A thoughtful sample payment.',
        'expiry' => 'Valid for 3 days',
        'instructions' => 'Scan to claim securely.',
    ];

    foreach (app(StampCatalog::class)->options() as $design) {
        $response = $this->postJson(route('x-change.stamps.preview'), [
            'design_id' => $design['id'],
            'revision' => $design['revision'],
            'marker' => 'none',
            'slots' => $slots,
        ]);

        if ($response->status() !== 200) {
            throw new RuntimeException($design['id'].'@'.$design['revision'].': '.$response->getContent());
        }

        $contents = base64_decode(explode(',', $response->json('image'), 2)[1], true);
        expect(array_slice(getimagesizefromstring($contents), 0, 2))->toBe([1200, 630]);
    }
});
