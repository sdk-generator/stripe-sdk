<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\NaverPayFunding;

final class NaverPay extends DTO
{
    public NaverPayFunding $funding;
}
