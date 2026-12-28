<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\MandateOptions;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \TypedArray\TypedMap;

final class SupportedTypes extends TypedMap
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypes $type;
}
