<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post\Documents\BankAccountOwnershipVerification;

final class Documents extends DTO
{
    public BankAccountOwnershipVerification $bank_account_ownership_verification;
}
