<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccount\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccount\Option1\Documents\BankAccountOwnershipVerification;

final class Documents extends DTO
{
    public BankAccountOwnershipVerification $bank_account_ownership_verification;
}
