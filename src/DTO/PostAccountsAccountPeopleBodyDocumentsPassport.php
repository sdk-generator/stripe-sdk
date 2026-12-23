<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyDocumentsPassportFiles;

final class PostAccountsAccountPeopleBodyDocumentsPassport extends DTO
{
    public PostAccountsAccountPeopleBodyDocumentsPassportFiles $files;
}
