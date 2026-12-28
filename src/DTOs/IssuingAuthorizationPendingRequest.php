<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IssuingAuthorizationPendingRequest extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingAuthorizationAmountDetails $amount_details;

    #[Required]
    public string $currency;

    #[Required]
    public bool $is_amount_controllable;

    #[Required]
    public int $merchant_amount;

    #[Required]
    public string $merchant_currency;

    public ?int $network_risk_score;
}
