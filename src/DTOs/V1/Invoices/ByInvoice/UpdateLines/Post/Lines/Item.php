<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceUpdateLinesBodyLinesItemDiscounts, PostInvoicesInvoiceUpdateLinesBodyLinesItemTaxAmounts,
    StringMap
};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\UpdateLines\Post\Lines\Item\{Period, PriceData, Pricing};

final class Item extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemDiscounts|string $discounts;

    #[Required, Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    public Period $period;

    public PriceData $price_data;

    public Pricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;
}
