<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\ByPerson\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyDocumentsCompanyAuthorizationFiles;

final class CompanyAuthorization extends DTO
{
    public PostAccountsAccountPeoplePersonBodyDocumentsCompanyAuthorizationFiles $files;
}
