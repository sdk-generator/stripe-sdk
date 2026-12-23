<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\SupportedTypes;
use \TypedArray\TypedCollection;

final class PaymentMethodOptionsCardMandateOptionsSupportedTypes extends TypedCollection
{
    protected SupportedTypes $type;
}
