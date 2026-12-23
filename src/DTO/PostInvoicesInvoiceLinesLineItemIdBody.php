<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesInvoiceLinesLineItemIdBodyDiscounts, PostInvoicesInvoiceLinesLineItemIdBodyTaxAmounts, StringMap
};

final class PostInvoicesInvoiceLinesLineItemIdBody extends DTO
{
    public int $amount;

    #[Length(max: 5000)]
    public string $description;

    public bool $discountable;

    public PostInvoicesInvoiceLinesLineItemIdBodyDiscounts|string $discounts;

    public StringMap $expand;

    public string|stdClass $metadata;

    public PostInvoicesInvoiceLinesLineItemIdBodyPeriod $period;

    public PostInvoicesInvoiceLinesLineItemIdBodyPriceData $price_data;

    public PostInvoicesInvoiceLinesLineItemIdBodyPricing $pricing;

    public int $quantity;

    public string $quantity_decimal;

    public PostInvoicesInvoiceLinesLineItemIdBodyTaxAmounts|string $tax_amounts;

    public StringMap|string $tax_rates;
}
