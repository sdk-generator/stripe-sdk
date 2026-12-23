<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPricesBodyTiersItem;
use \TypedArray\TypedCollection;

final class PostPricesBodyTiers extends TypedCollection
{
    protected PostPricesBodyTiersItem $type;
}
