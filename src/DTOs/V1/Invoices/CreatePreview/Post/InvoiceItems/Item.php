<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItems;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Invoices\CreatePreview\Post\InvoiceItems\Item\Discounts;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\InvoiceItems\Item\{Period, PriceData};
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class Item extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public Discounts|string $discounts;

    #[Length(max: 5000)]
    public string $invoiceitem;

    public string|stdClass $metadata;

    public Period $period;

    #[Length(max: 5000)]
    public string $price;

    public PriceData $price_data;

    public int $quantity;

    public string $quantity_decimal;

    public CurrencyOptionTaxBehavior $tax_behavior;

    public string $tax_code;

    public StringMap|string $tax_rates;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
