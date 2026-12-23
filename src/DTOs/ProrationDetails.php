<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ProrationDetailsDiscountAmounts;

final class ProrationDetails extends DTO
{
    public ?InvoiceItemProrationCreditedItems $credited_items;

    #[Required]
    public ProrationDetailsDiscountAmounts $discount_amounts;
}
