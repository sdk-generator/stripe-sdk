<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Radar;

use \StripeSDK\DTOs\Radar\ValueListItem;
use \TypedArray\TypedCollection;

final class ValueListItemArray extends TypedCollection
{
    protected ValueListItem $type;
}
