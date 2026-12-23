<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\MandateData\Option2\CustomerAcceptance;

final class Option2 extends DTO
{
    #[Required]
    public CustomerAcceptance $customer_acceptance;
}
