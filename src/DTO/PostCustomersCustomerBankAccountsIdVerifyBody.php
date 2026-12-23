<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IntegerMap, StringMap};

final class PostCustomersCustomerBankAccountsIdVerifyBody extends DTO
{
    public IntegerMap $amounts;

    public StringMap $expand;
}
