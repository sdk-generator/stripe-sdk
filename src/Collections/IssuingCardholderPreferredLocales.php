<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Issuing\CardholderPreferredLocales;
use \TypedArray\TypedCollection;

final class IssuingCardholderPreferredLocales extends TypedCollection
{
    protected CardholderPreferredLocales $type;
}
