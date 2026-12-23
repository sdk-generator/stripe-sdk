<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AccountHolderType, AccountType};

final class UsBankAccount extends DTO
{
    public AccountHolderType $account_holder_type;

    public AccountType $account_type;
}
