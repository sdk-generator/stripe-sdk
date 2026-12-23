<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\NetworksRequested;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountNetworksRequested extends TypedMap
{
    protected NetworksRequested $type;
}
