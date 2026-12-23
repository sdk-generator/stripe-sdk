<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class SetupAttemptPaymentMethodDetailsCard extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $brand;

    public ?SetupAttemptPaymentMethodDetailsCardChecks $checks;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public ?int $exp_month;

    public ?int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $funding;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000), NullableField]
    public ?string $network;

    public ?ThreeDSecureDetails $three_d_secure;

    public ?SetupAttemptPaymentMethodDetailsCardWallet $wallet;
}
