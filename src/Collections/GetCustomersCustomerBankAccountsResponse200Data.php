<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\BankAccount;
use \TypedArray\TypedCollection;

final class GetCustomersCustomerBankAccountsResponse200Data extends TypedCollection
{
    protected BankAccount $type;
}
