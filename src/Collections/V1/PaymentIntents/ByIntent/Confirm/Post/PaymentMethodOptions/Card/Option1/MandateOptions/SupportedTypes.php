<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\MandateOptions;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \TypedArray\TypedCollection;

final class SupportedTypes extends TypedCollection
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypes $type;
}
