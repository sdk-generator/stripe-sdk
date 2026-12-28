<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ChargeOutcomeAdviceCode;

final class ChargeOutcome extends DTO
{
    public ?ChargeOutcomeAdviceCode $advice_code;

    #[Length(max: 5000), NullableField]
    public ?string $network_advice_code;

    #[Length(max: 5000), NullableField]
    public ?string $network_decline_code;

    #[Length(max: 5000), NullableField]
    public ?string $network_status;

    #[Length(max: 5000), NullableField]
    public ?string $reason;

    #[Length(max: 5000)]
    public string $risk_level;

    public int $risk_score;

    public string|Rule $rule;

    #[Length(max: 5000), NullableField]
    public ?string $seller_message;

    #[Required, Length(max: 5000)]
    public string $type;
}
