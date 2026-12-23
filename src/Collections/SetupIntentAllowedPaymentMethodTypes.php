<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SetupIntentAllowedPaymentMethodTypes as SetupIntentAllowedPaymentMethodTypes2;
use \TypedArray\TypedCollection;

final class SetupIntentAllowedPaymentMethodTypes extends TypedCollection
{
    protected SetupIntentAllowedPaymentMethodTypes2 $type;
}
