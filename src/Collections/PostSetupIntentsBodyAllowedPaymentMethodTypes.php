<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
