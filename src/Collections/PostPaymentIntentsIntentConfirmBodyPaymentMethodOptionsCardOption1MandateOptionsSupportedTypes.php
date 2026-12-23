<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypesItem;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1MandateOptionsSupportedTypes extends TypedCollection
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypesItem $type;
}
