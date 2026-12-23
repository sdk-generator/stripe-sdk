<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\Options\Document\Option1;

final class Options extends DTO
{
    public string|Option1 $document;
}
