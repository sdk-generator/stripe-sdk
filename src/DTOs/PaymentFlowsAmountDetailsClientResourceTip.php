<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentFlowsAmountDetailsClientResourceTip extends DTO
{
    public int $amount;
}
