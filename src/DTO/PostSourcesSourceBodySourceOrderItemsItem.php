<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type111;

final class PostSourcesSourceBodySourceOrderItemsItem extends DTO
{
    public int $amount;

    public string $currency;

    #[Length(max: 1000)]
    public string $description;

    #[Length(max: 5000)]
    public string $parent;

    public int $quantity;

    #[Length(max: 5000)]
    public Type111 $type;
}
