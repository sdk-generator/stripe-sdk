<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsLineItemsItemTax extends DTO
{
    #[Required]
    public int $total_tax_amount;
}
