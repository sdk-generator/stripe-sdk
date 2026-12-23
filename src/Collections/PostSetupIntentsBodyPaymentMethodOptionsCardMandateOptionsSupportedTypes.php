<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypesItem;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes extends TypedMap
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypesItem $type;
}
