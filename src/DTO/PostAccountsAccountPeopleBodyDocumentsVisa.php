<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeopleBodyDocumentsVisaFiles;

final class PostAccountsAccountPeopleBodyDocumentsVisa extends DTO
{
    public PostAccountsAccountPeopleBodyDocumentsVisaFiles $files;
}
