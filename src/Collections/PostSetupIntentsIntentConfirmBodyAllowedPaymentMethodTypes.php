<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\PostAllowedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyAllowedPaymentMethodTypes extends TypedMap
{
    protected PostAllowedPaymentMethodTypes $type;
}
