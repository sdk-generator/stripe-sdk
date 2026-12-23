<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\Card\Option1\MandateOptionsSupportedTypes;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyPaymentMethodOptionsCardOption1MandateOptionsSupportedTypes extends TypedCollection
{
    protected MandateOptionsSupportedTypes $type;
}
