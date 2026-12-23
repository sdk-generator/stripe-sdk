<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyDocumentsVisaFiles;

final class Visa extends DTO
{
    public PostAccountsAccountPeopleBodyDocumentsVisaFiles $files;
}
