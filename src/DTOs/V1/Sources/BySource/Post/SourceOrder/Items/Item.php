<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder\Items;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Sources\BySource\Post\SourceOrder\Items\ItemType;

final class Item extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 1000)]
    public string $description;

    #[Length(max: 5000)]
    public string $parent;

    public int $quantity;

    #[Length(max: 5000)]
    public ItemType $type;
}
