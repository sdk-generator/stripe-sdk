<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostPlansBodyTiersItem;
use \TypedArray\TypedCollection;

final class PostPlansBodyTiers extends TypedCollection
{
    protected PostPlansBodyTiersItem $type;
}
