<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyDocumentsCompanyAuthorizationFiles;

final class CompanyAuthorization extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsCompanyAuthorizationFiles $files;
}
