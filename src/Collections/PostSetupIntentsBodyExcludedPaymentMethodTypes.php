<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\PostExcludedPaymentMethodTypes;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyExcludedPaymentMethodTypes extends TypedMap
{
    protected PostExcludedPaymentMethodTypes $type;
}
