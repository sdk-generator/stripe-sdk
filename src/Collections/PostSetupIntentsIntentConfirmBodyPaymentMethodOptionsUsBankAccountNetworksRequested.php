<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\NetworksRequested;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountNetworksRequested extends TypedMap
{
    protected NetworksRequested $type;
}
