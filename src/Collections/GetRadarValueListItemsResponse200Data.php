<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\RadarValueListItem;
use \TypedArray\TypedCollection;

final class GetRadarValueListItemsResponse200Data extends TypedCollection
{
    protected RadarValueListItem $type;
}
