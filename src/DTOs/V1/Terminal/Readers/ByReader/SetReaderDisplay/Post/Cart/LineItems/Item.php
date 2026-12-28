<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\SetReaderDisplay\Post\Cart\LineItems;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $description;

    #[Required]
    public int $quantity;
}
