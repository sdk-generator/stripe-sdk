<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\ByPerson\Post\Documents\Passport\Files;

final class Passport extends DTO
{
    public Files $files;
}
