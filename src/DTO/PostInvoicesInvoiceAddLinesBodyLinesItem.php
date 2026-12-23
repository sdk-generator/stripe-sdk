<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceAddLinesBodyLinesItemDiscounts, PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmounts, StringMap
};

final class PostInvoicesInvoiceAddLinesBodyLinesItem extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesInvoiceAddLinesBodyLinesItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $invoice_item;

    public string|stdClass $metadata;

    public PostInvoicesInvoiceAddLinesBodyLinesItemPeriod $period;

    public PostInvoicesInvoiceAddLinesBodyLinesItemPriceData $price_data;

    public PostInvoicesInvoiceAddLinesBodyLinesItemPricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public PostInvoicesInvoiceAddLinesBodyLinesItemTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;
}
