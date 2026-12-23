<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypesItem;
use \TypedArray\TypedCollection;

final class PaymentMethodOptionsCardMandateOptionsSupportedTypes extends TypedCollection
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypesItem $type;
}
