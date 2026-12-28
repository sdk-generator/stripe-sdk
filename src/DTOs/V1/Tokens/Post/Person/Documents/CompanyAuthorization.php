<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person\Documents;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Tokens\Post\Person\Documents\CompanyAuthorization\Files;

final class CompanyAuthorization extends DTO
{
    public Files $files;
}
