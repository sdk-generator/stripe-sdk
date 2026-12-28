<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\CompanyAuthorization\Files;

final class CompanyAuthorization extends DTO
{
    public Files $files;
}
