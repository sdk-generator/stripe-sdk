<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BillingBillResourceInvoicingTaxesTaxTaxBehavior;

final class ShippingCost extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $shipping_rate;

    public BillingBillResourceInvoicingTaxesTaxTaxBehavior $tax_behavior;

    public string $tax_code;
}
