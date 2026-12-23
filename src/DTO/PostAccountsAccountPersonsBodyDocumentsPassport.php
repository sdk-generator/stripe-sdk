<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyDocumentsPassportFiles;

final class PostAccountsAccountPersonsBodyDocumentsPassport extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsPassportFiles $files;
}
