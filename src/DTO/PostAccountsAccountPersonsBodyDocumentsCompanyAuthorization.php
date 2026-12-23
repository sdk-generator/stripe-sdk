<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyDocumentsCompanyAuthorizationFiles;

final class PostAccountsAccountPersonsBodyDocumentsCompanyAuthorization extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsCompanyAuthorizationFiles $files;
}
