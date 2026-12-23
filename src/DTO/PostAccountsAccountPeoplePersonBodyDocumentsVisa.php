<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPeoplePersonBodyDocumentsVisaFiles;

final class PostAccountsAccountPeoplePersonBodyDocumentsVisa extends DTO
{
    public PostAccountsAccountPeoplePersonBodyDocumentsVisaFiles $files;
}
