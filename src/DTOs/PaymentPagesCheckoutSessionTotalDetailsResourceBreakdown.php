<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PaymentPagesCheckoutSessionTotalDetailsResourceBreakdownDiscounts,
    PaymentPagesCheckoutSessionTotalDetailsResourceBreakdownTaxes
};

final class PaymentPagesCheckoutSessionTotalDetailsResourceBreakdown extends DTO
{
    #[Required]
    public PaymentPagesCheckoutSessionTotalDetailsResourceBreakdownDiscounts $discounts;

    #[Required]
    public PaymentPagesCheckoutSessionTotalDetailsResourceBreakdownTaxes $taxes;
}
