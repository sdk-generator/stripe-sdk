<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostInvoicesCreatePreviewBodyInvoiceItemsItemDiscounts, StringMap};
use \StripeSDK\Enums\TaxBehavior2;

final class PostInvoicesCreatePreviewBodyInvoiceItemsItem extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesCreatePreviewBodyInvoiceItemsItemDiscounts|string $discounts;

    #[Length(max: 5000)]
    public string $invoiceitem;

    public string|stdClass $metadata;

    public PostInvoicesCreatePreviewBodyInvoiceItemsItemPeriod $period;

    #[Length(max: 5000)]
    public string $price;

    public PostInvoicesCreatePreviewBodyInvoiceItemsItemPriceData $price_data;

    public int $quantity;

    public string $quantity_decimal;

    public TaxBehavior2 $tax_behavior;

    public string $tax_code;

    public StringMap|string $tax_rates;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
