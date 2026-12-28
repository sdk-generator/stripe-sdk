<?php
declare(strict_types=1);

namespace StripeSDK\Collections\SetupIntentPaymentMethodOptionsCardMandateOptions;

use \StripeSDK\Enums\PaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \TypedArray\TypedCollection;

final class SupportedTypes extends TypedCollection
{
    protected PaymentMethodOptionsCardMandateOptionsSupportedTypes $type;
}
