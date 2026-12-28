<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\DiscountsResourceDiscountAmountArray;

final class ProrationDetails extends DTO
{
    public ?InvoiceItemProrationCreditedItems $credited_items;

    #[Required]
    public DiscountsResourceDiscountAmountArray $discount_amounts;
}
