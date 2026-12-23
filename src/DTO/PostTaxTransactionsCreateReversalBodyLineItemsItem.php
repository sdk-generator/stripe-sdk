<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTaxTransactionsCreateReversalBodyLineItemsItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_tax;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $original_line_item;

    public int $quantity;

    #[Required, Length(max: 500)]
    public string $reference;
}
