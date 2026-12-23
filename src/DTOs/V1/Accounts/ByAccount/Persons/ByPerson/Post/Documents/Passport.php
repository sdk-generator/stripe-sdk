<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsPersonBodyDocumentsPassportFiles;

final class Passport extends DTO
{
    public PostAccountsAccountPersonsPersonBodyDocumentsPassportFiles $files;
}
