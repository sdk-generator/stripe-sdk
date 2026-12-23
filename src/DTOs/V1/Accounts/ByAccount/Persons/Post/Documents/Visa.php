<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyDocumentsVisaFiles;

final class Visa extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsVisaFiles $files;
}
