<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\Post\NaverPayFunding;

final class NaverPay extends DTO
{
    public NaverPayFunding $funding;
}
