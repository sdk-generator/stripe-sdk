<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, TaxProductResourceLineItemTaxBreakdownArray};
use \StripeSDK\Enums\BillingBillResourceInvoicingTaxesTaxTaxBehavior;

final class CalculationLineItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_tax;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'tax.calculation_line_item';

    #[Length(max: 5000), NullableField]
    public ?string $performance_location;

    #[Length(max: 5000), NullableField]
    public ?string $product;

    #[Required]
    public int $quantity;

    #[Required, Length(max: 5000)]
    public string $reference;

    #[Required]
    public BillingBillResourceInvoicingTaxesTaxTaxBehavior $tax_behavior;

    public ?TaxProductResourceLineItemTaxBreakdownArray $tax_breakdown;

    #[Required, Length(max: 5000)]
    public string $tax_code;
}
