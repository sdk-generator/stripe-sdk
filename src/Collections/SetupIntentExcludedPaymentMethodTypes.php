<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SetupIntentExcludedPaymentMethodTypes as SetupIntentExcludedPaymentMethodTypes2;
use \TypedArray\TypedCollection;

final class SetupIntentExcludedPaymentMethodTypes extends TypedCollection
{
    protected SetupIntentExcludedPaymentMethodTypes2 $type;
}
