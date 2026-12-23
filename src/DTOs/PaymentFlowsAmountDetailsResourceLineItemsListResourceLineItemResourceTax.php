<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PaymentFlowsAmountDetailsResourceLineItemsListResourceLineItemResourceTax extends DTO
{
    #[Required]
    public int $total_tax_amount;
}
