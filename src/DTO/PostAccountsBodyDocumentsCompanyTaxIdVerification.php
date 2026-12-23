<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAccountsBodyDocumentsCompanyTaxIdVerification extends DTO
{
    public StringMap $files;
}
