<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested;

final class Networks extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested $requested;
}
