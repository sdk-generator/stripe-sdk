<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PreferredLocales;
use \TypedArray\TypedCollection;

final class IssuingCardholderPreferredLocales extends TypedCollection
{
    protected PreferredLocales $type;
}
