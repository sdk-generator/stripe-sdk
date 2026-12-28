<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Networks;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\NetworksRequested;
use \TypedArray\TypedMap;

final class Requested extends TypedMap
{
    protected NetworksRequested $type;
}
