<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypesItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes extends TypedMap
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypesItem $type;
}
