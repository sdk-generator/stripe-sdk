<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoiceitems;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Invoiceitems\Post\Discounts;
use \StripeSDK\DTOs\V1\Invoiceitems\Post\{Period, PriceData, Pricing};
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Post extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public Discounts|string $discounts;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $invoice;

    public string|stdClass $metadata;

    public Period $period;

    public PriceData $price_data;

    public Pricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    #[Length(max: 5000)]
    public string $subscription;

    public CurrencyOptionTaxBehavior $tax_behavior;

    public string $tax_code;

    public StringMap $tax_rates;

    public string $unit_amount_decimal;
}
