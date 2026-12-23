<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post\TaxIdData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\Post\TaxIdData\ItemType;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public ItemType $type;

    #[Required]
    public string $value;
}
