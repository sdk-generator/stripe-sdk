<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{LineItemsDiscountAmountArray, LineItemsTaxAmountArray};

final class PaymentPagesCheckoutSessionTotalDetailsResourceBreakdown extends DTO
{
    #[Required]
    public LineItemsDiscountAmountArray $discounts;

    #[Required]
    public LineItemsTaxAmountArray $taxes;
}
