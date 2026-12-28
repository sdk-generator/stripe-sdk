<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Transactions\CreateReversal\Post\LineItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Item extends DTO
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
