<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\ByPaymentMethod\Post\{UsBankAccountAccountHolderType, UsBankAccountAccountType};

final class UsBankAccount extends DTO
{
    public UsBankAccountAccountHolderType $account_holder_type;

    public UsBankAccountAccountType $account_type;
}
