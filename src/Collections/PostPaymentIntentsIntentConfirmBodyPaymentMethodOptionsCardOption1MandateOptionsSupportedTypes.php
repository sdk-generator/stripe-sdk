<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\MandateOptionsSupportedTypes;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1MandateOptionsSupportedTypes extends TypedCollection
{
    protected MandateOptionsSupportedTypes $type;
}
