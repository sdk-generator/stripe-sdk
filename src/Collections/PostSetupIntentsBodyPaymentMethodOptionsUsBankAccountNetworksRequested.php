<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount\NetworksRequested;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountNetworksRequested extends TypedMap
{
    protected NetworksRequested $type;
}
