<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested;

final class PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1Networks extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsUsBankAccountOption1NetworksRequested $requested;
}
