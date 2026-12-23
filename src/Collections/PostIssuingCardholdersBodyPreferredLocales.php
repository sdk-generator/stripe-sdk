<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PreferredLocales;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodyPreferredLocales extends TypedMap
{
    protected PreferredLocales $type;
}
