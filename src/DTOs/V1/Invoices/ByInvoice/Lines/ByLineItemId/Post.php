<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceLinesLineItemIdBodyDiscounts, PostInvoicesInvoiceLinesLineItemIdBodyTaxAmounts, StringMap
};
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Lines\ByLineItemId\Post\{Period, PriceData, Pricing};

final class Post extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesInvoiceLinesLineItemIdBodyDiscounts|string $discounts;

    public StringMap $expand;

    public string|stdClass $metadata;

    public Period $period;

    public PriceData $price_data;

    public Pricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public PostInvoicesInvoiceLinesLineItemIdBodyTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;
}
