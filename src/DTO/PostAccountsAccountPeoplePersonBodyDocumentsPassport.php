<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyDocumentsPassportFiles;

final class PostAccountsAccountPeoplePersonBodyDocumentsPassport extends DTO
{
    public PostAccountsAccountPeoplePersonBodyDocumentsPassportFiles $files;
}
