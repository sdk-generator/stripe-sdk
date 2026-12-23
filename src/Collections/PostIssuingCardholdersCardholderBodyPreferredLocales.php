<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder\PostPreferredLocales;
use \TypedArray\TypedMap;

final class PostIssuingCardholdersCardholderBodyPreferredLocales extends TypedMap
{
    protected PostPreferredLocales $type;
}
