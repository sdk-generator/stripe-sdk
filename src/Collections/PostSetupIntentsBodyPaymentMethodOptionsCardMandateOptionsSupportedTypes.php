<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodOptions\Card\MandateOptionsSupportedTypes;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes extends TypedMap
{
    protected MandateOptionsSupportedTypes $type;
}
