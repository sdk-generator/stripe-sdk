<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsBodyDocumentsVisaFiles;

final class PostAccountsAccountPersonsBodyDocumentsVisa extends DTO
{
    public PostAccountsAccountPersonsBodyDocumentsVisaFiles $files;
}
