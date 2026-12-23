<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Transactions\CreateReversal;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostTaxTransactionsCreateReversalBodyLineItems, StringMap};
use \StripeSDK\DTOs\V1\Tax\Transactions\CreateReversal\Post\ShippingCost;
use \StripeSDK\Enums\V1\Tax\Transactions\CreateReversal\PostMode;

final class Post extends DTO
{
    public StringMap $expand;

    public int $flat_amount;

    public PostTaxTransactionsCreateReversalBodyLineItems $line_items;

    public StringMap $metadata;

    #[Required]
    public PostMode $mode;

    #[Required, Length(max: 5000)]
    public string $original_transaction;

    #[Required, Length(max: 500)]
    public string $reference;

    public ShippingCost $shipping_cost;
}
