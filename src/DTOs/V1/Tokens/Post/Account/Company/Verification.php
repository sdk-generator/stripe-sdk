<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Account\Company;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tokens\Post\Account\Company\Verification\Document;

final class Verification extends DTO
{
    public Document $document;
}
