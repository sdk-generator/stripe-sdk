<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested;

final class Networks extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested $requested;
}
