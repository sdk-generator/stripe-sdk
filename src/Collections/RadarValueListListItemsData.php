<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Radar\ValueListItem;
use \TypedArray\TypedCollection;

final class RadarValueListListItemsData extends TypedCollection
{
    protected ValueListItem $type;
}
