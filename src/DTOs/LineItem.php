<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    BillingBillResourceInvoicingTaxesTaxArray, DiscountsResourceDiscountAmountArray,
    InvoicesResourcePretaxCreditAmountArray, StringMap
};
use \StripeSDK\Collections\LineItem\Discounts;

final class LineItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?DiscountsResourceDiscountAmountArray $discount_amounts;

    #[Required]
    public bool $discountable;

    #[Required]
    public Discounts $discounts;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $invoice;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'line_item';

    public ?BillingBillResourceInvoicingLinesParentsInvoiceLineItemParent $parent;

    #[Required]
    public InvoiceLineItemPeriod $period;

    public ?InvoicesResourcePretaxCreditAmountArray $pretax_credit_amounts;

    public ?BillingBillResourceInvoicingPricingPricing $pricing;

    public ?int $quantity;

    public ?string $quantity_decimal;

    public string|Subscription|null $subscription;

    #[Required]
    public int $subtotal;

    public ?BillingBillResourceInvoicingTaxesTaxArray $taxes;
}
