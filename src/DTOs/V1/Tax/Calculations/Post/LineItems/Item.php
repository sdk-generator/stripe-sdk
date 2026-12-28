<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post\LineItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\BillingBillResourceInvoicingTaxesTaxTaxBehavior;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $performance_location;

    #[Length(max: 5000)]
    public string $product;

    public int $quantity;

    #[Length(max: 500)]
    public string $reference;

    public BillingBillResourceInvoicingTaxesTaxTaxBehavior $tax_behavior;

    public string $tax_code;
}
