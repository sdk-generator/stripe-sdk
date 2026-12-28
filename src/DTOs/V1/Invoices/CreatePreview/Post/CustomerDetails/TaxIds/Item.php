<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\CustomerDetails\TaxIds;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Invoices\CreatePreview\Post\CustomerDetails\TaxIds\ItemType;

final class Item extends DTO
{
    #[Required, Length(max: 5000)]
    public ItemType $type;

    #[Required]
    public string $value;
}
