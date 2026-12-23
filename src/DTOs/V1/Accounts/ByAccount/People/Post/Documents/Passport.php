<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyDocumentsPassportFiles;

final class Passport extends DTO
{
    public PostAccountsAccountPeopleBodyDocumentsPassportFiles $files;
}
