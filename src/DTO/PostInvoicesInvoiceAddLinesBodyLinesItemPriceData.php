<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxBehavior2;

final class PostInvoicesInvoiceAddLinesBodyLinesItemPriceData extends DTO
{
    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $product;

    public PostInvoicesInvoiceAddLinesBodyLinesItemPriceDataProductData $product_data;

    public TaxBehavior2 $tax_behavior;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
