<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\MandateOptionsSupportedTypes;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes extends TypedMap
{
    protected MandateOptionsSupportedTypes $type;
}
