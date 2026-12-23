<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\Lines;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceAddLinesBodyLinesItemDiscounts, PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmounts, StringMap
};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\AddLines\Post\Lines\Item\{Period, PriceData, Pricing};

final class Item extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesInvoiceAddLinesBodyLinesItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $invoice_item;

    public string|stdClass $metadata;

    public Period $period;

    public PriceData $price_data;

    public Pricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;
}
