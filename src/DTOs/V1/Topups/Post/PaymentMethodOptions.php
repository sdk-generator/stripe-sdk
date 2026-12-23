<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Topups\Post\PaymentMethodOptions\UsBankAccount;

final class PaymentMethodOptions extends DTO
{
    public UsBankAccount $us_bank_account;
}
