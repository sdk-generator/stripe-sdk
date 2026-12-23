<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingAuthorizationsBodyAmountDetails extends DTO
{
    public int $atm_fee;

    public int $cashback_amount;
}
