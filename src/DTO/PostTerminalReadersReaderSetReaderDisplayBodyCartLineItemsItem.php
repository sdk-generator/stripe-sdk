<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostTerminalReadersReaderSetReaderDisplayBodyCartLineItemsItem extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $description;

    #[Required]
    public int $quantity;
}
