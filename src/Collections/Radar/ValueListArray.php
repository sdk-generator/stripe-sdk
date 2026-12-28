<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Radar;

use \StripeSDK\DTOs\Radar\ValueList;
use \TypedArray\TypedCollection;

final class ValueListArray extends TypedCollection
{
    protected ValueList $type;
}
