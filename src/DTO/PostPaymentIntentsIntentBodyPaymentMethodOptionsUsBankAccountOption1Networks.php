<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1Networks extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested $requested;
}
