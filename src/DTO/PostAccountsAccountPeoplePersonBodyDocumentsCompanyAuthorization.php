<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyDocumentsCompanyAuthorizationFiles;

final class PostAccountsAccountPeoplePersonBodyDocumentsCompanyAuthorization extends DTO
{
    public PostAccountsAccountPeoplePersonBodyDocumentsCompanyAuthorizationFiles $files;
}
