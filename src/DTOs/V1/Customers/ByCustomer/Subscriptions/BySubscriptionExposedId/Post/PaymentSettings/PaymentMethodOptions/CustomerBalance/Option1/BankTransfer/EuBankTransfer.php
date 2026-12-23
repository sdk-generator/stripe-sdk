<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\CustomerBalance\Option1\BankTransfer;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class EuBankTransfer extends DTO
{
    #[Required, Length(max: 5000)]
    public string $country;
}
