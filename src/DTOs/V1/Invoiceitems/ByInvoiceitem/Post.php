<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Invoiceitems\ByInvoiceitem\Post\Discounts;
use \StripeSDK\DTOs\V1\Invoiceitems\ByInvoiceitem\Post\{Period, PriceData, Pricing};
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;
use \StripeSDK\Enums\V1\Invoiceitems\ByInvoiceitem\PostInvoicingRules;

final class Post extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public Discounts|string $discounts;

    public StringMap $expand;

    public PostInvoicingRules $invoicing_rules;

    public string|stdClass $metadata;

    public Period $period;

    public PriceData $price_data;

    public Pricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public CurrencyOptionTaxBehavior $tax_behavior;

    public string $tax_code;

    public StringMap|string $tax_rates;

    public string $unit_amount_decimal;
}
