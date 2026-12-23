<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AllowedTypes;
use \TypedArray\TypedCollection;

final class GelatoSessionDocumentOptionsAllowedTypes extends TypedCollection
{
    protected AllowedTypes $type;
}
