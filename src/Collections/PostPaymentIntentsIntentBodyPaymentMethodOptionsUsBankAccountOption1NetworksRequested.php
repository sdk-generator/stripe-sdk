<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\Option1\NetworksRequested;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested extends TypedCollection
{
    protected NetworksRequested $type;
}
