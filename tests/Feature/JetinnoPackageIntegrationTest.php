<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use LBHurtado\XApiJetinno\Contracts\MachineSales;
use LBHurtado\XChange\Integrations\XApi\JetinnoMachineSales;

it('installs the Jetinno adapter with routes disabled by default', function (): void {
    expect(app(MachineSales::class))->toBeInstanceOf(JetinnoMachineSales::class)
        ->and(config('jetinno.connection'))->toBe('jetinno')
        ->and(config('x-api.connections.jetinno.driver'))->toBe('jetinno')
        ->and(config('jetinno.enabled'))->toBeFalse()
        ->and(Route::has('jetinno.qr-code'))->toBeFalse();
});
