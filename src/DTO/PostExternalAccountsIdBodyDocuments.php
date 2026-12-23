<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostExternalAccountsIdBodyDocuments extends DTO
{
    public PostExternalAccountsIdBodyDocumentsBankAccountOwnershipVerification $bank_account_ownership_verification;
}
