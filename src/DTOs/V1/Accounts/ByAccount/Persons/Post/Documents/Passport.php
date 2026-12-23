<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyDocumentsPassportFiles;

final class Passport extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsPassportFiles $files;
}
