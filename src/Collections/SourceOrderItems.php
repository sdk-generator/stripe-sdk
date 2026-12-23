<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SourceOrderItem;
use \TypedArray\TypedCollection;

final class SourceOrderItems extends TypedCollection
{
    protected SourceOrderItem $type;
}
