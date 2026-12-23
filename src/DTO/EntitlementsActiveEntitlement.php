<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class EntitlementsActiveEntitlement extends DTO
{
    #[Required]
    public string|EntitlementsFeature $feature;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $lookup_key;

    #[Wire('object')]
    public const string OBJECT = 'entitlements.active_entitlement';
}
