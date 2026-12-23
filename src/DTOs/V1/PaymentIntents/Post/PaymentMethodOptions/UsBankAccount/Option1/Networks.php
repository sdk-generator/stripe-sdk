<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post\PaymentMethodOptions\UsBankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested;

final class Networks extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested $requested;
}
