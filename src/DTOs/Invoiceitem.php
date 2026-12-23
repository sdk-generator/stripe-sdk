<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    InvoiceitemDiscounts, InvoiceitemFrozenFields, InvoiceitemInvoicingRules, InvoiceitemTaxRates, StringMap
};
use \StripeSDK\DTOs\TestHelpers\TestClock;

final class Invoiceitem extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public int $date;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public bool $discountable;

    public ?InvoiceitemDiscounts $discounts;

    public InvoiceitemFrozenFields $frozen_fields;

    #[Required, Length(max: 5000)]
    public string $id;

    public string|Invoice|null $invoice;

    public InvoiceitemInvoicingRules $invoicing_rules;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    public int $net_amount;

    #[Wire('object')]
    public const string OBJECT = 'invoiceitem';

    public ?BillingBillResourceInvoiceItemParentsInvoiceItemParent $parent;

    #[Required]
    public InvoiceLineItemPeriod $period;

    public ?BillingBillResourceInvoicingPricingPricing $pricing;

    #[Required]
    public bool $proration;

    public ProrationDetails $proration_details;

    #[Required]
    public int $quantity;

    #[Required]
    public string $quantity_decimal;

    public ?InvoiceitemTaxRates $tax_rates;

    public string|TestClock|null $test_clock;
}
