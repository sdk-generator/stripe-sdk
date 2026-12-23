<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoiceitemsInvoiceitemBodyDiscounts, StringMap};
use \StripeSDK\Enums\{InvoicingRules, TaxBehavior2};

final class PostInvoiceitemsInvoiceitemBody extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoiceitemsInvoiceitemBodyDiscounts|string $discounts;

    public StringMap $expand;

    public InvoicingRules $invoicing_rules;

    public string|stdClass $metadata;

    public PostInvoiceitemsInvoiceitemBodyPeriod $period;

    public PostInvoiceitemsInvoiceitemBodyPriceData $price_data;

    public PostInvoiceitemsInvoiceitemBodyPricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public TaxBehavior2 $tax_behavior;

    public string $tax_code;

    public StringMap|string $tax_rates;

    public string $unit_amount_decimal;
}
