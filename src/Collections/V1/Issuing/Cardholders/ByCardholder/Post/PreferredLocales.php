<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post;

use \StripeSDK\Enums\CardholderPreferredLocales;
use \TypedArray\TypedMap;

final class PreferredLocales extends TypedMap
{
    protected CardholderPreferredLocales $type;
}
