<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\Post\Individual;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Post\Individual\Verification\Document;

final class Verification extends DTO
{
    public Document $document;
}
