<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Plans\Post\Tiers\Item;
use \TypedArray\TypedCollection;

final class PostPlansBodyTiers extends TypedCollection
{
    protected Item $type;
}
