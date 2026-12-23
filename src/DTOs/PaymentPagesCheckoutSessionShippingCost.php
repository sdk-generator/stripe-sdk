<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionShippingCostTaxes;

final class PaymentPagesCheckoutSessionShippingCost extends DTO
{
    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_tax;

    #[Required]
    public int $amount_total;

    public string|ShippingRate|null $shipping_rate;

    public PaymentPagesCheckoutSessionShippingCostTaxes $taxes;
}
