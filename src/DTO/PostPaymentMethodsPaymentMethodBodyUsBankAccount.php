<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AccountHolderType, AccountType};

final class PostPaymentMethodsPaymentMethodBodyUsBankAccount extends DTO
{
    public AccountHolderType $account_holder_type;

    public AccountType $account_type;
}
