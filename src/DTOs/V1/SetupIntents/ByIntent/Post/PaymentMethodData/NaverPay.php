<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodNaverPayFunding;

final class NaverPay extends DTO
{
    public PaymentMethodNaverPayFunding $funding;
}
