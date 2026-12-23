<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Radar\ValueList;
use \TypedArray\TypedCollection;

final class GetRadarValueListsResponse200Data extends TypedCollection
{
    protected ValueList $type;
}
