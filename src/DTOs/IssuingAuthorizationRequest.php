<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingAuthorizationRequestReason;

final class IssuingAuthorizationRequest extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingAuthorizationAmountDetails $amount_details;

    #[Required]
    public bool $approved;

    #[Length(max: 5000), NullableField]
    public ?string $authorization_code;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Required]
    public int $merchant_amount;

    #[Required, Length(max: 5000)]
    public string $merchant_currency;

    public ?int $network_risk_score;

    #[Required]
    public IssuingAuthorizationRequestReason $reason;

    #[Length(max: 5000), NullableField]
    public ?string $reason_message;

    public ?int $requested_at;
}
