<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Accounts\ByAccount\Persons\Post\Documents\Visa\Files;

final class Visa extends DTO
{
    public Files $files;
}
