<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Prices\Post;

use \StripeSDK\DTOs\V1\Prices\Post\Tiers\Item;
use \TypedArray\TypedCollection;

final class Tiers extends TypedCollection
{
    protected Item $type;
}
