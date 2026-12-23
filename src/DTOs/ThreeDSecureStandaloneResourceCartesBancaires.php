<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ThreeDSecureStandaloneResourceCartesBancaires extends DTO
{
    #[Required, Length(max: 5000)]
    public string $avalgo;

    #[Length(max: 5000), NullableField]
    public ?string $cb_exemption;

    #[Length(max: 5000), NullableField]
    public ?string $cb_score;
}
