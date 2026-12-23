<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\AllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected AllowedPaymentMethodTypes $type;
}
