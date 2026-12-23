<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyBankAccountOption1Documents extends DTO
{
    public PostAccountsBodyBankAccountOption1DocumentsBankAccountOwnershipVerification $bank_account_ownership_verification;
}
