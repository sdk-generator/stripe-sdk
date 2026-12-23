<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\RadarValueListItem;
use \TypedArray\TypedCollection;

final class RadarValueListListItemsData extends TypedCollection
{
    protected RadarValueListItem $type;
}
