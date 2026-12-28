<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1\Networks;

use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1\NetworksRequested;
use \TypedArray\TypedCollection;

final class Requested extends TypedCollection
{
    protected NetworksRequested $type;
}
