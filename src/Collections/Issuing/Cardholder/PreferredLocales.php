<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing\Cardholder;

use \StripeSDK\Enums\CardholderPreferredLocales;
use \TypedArray\TypedCollection;

final class PreferredLocales extends TypedCollection
{
    protected CardholderPreferredLocales $type;
}
