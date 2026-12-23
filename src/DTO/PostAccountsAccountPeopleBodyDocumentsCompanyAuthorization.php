<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyDocumentsCompanyAuthorizationFiles;

final class PostAccountsAccountPeopleBodyDocumentsCompanyAuthorization extends DTO
{
    public PostAccountsAccountPeopleBodyDocumentsCompanyAuthorizationFiles $files;
}
