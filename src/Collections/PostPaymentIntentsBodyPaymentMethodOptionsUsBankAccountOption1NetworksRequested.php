<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentIntents\Post\PaymentMethodOptions\UsBankAccount\Option1\NetworksRequested;
use \TypedArray\TypedCollection;

final class PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested extends TypedCollection
{
    protected NetworksRequested $type;
}
