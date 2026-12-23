<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodCardRegulatedStatus;

final class PaymentMethodCard extends DTO
{
    #[Required, Length(max: 5000)]
    public string $brand;

    public ?PaymentMethodCardChecks $checks;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $display_brand;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Required, Length(max: 5000)]
    public string $funding;

    public ?PaymentMethodCardGeneratedCard $generated_from;

    #[Required, Length(max: 5000)]
    public string $last4;

    public ?Networks $networks;

    public ?PaymentMethodCardRegulatedStatus $regulated_status;

    public ?ThreeDSecureUsage $three_d_secure_usage;

    public ?PaymentMethodCardWallet $wallet;
}
