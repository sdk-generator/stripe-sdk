<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\PostPreferredLocales;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersBodyPreferredLocales extends TypedMap
{
    protected PostPreferredLocales $type;
}
