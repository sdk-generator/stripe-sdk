<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Company;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\Post\Company\Verification\Document;

final class Verification extends DTO
{
    public Document $document;
}
