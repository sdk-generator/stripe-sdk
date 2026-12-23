<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\SourceOrderItem;
use \TypedArray\TypedCollection;

final class SourceOrderItems extends TypedCollection
{
    protected SourceOrderItem $type;
}
