<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\RadarValueList;
use \TypedArray\TypedCollection;

final class GetRadarValueListsResponse200Data extends TypedCollection
{
    protected RadarValueList $type;
}
