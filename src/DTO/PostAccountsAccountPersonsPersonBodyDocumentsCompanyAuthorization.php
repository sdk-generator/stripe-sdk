<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsPersonBodyDocumentsCompanyAuthorizationFiles;

final class PostAccountsAccountPersonsPersonBodyDocumentsCompanyAuthorization extends DTO
{
    public PostAccountsAccountPersonsPersonBodyDocumentsCompanyAuthorizationFiles $files;
}
