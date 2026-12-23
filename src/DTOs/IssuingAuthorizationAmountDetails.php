<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class IssuingAuthorizationAmountDetails extends DTO
{
    public ?int $atm_fee;

    public ?int $cashback_amount;
}
