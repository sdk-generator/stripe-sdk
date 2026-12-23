<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceUpdateLinesBodyLinesItemDiscounts, PostInvoicesInvoiceUpdateLinesBodyLinesItemTaxAmounts,
    StringMap
};

final class PostInvoicesInvoiceUpdateLinesBodyLinesItem extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemDiscounts|string $discounts;

    #[Required, Length(max: 5000)]
    public string $id;

    public string|stdClass $metadata;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemPeriod $period;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemPriceData $price_data;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemPricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public PostInvoicesInvoiceUpdateLinesBodyLinesItemTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;
}
