<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1Networks extends DTO
{
    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested $requested;
}
