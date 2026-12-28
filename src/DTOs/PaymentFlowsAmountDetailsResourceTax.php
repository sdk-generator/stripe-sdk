<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentFlowsAmountDetailsResourceTax extends DTO
{
    public ?int $total_tax_amount;
}
