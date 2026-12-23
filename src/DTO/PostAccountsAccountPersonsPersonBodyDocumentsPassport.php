<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsPersonBodyDocumentsPassportFiles;

final class PostAccountsAccountPersonsPersonBodyDocumentsPassport extends DTO
{
    public PostAccountsAccountPersonsPersonBodyDocumentsPassportFiles $files;
}
