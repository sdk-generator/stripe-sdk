<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTokensBodyPersonDocumentsCompanyAuthorizationFiles;

final class PostTokensBodyPersonDocumentsCompanyAuthorization extends DTO
{
    public PostTokensBodyPersonDocumentsCompanyAuthorizationFiles $files;
}
