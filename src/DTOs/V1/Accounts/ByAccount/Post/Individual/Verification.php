<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Individual\Verification\{AdditionalDocument, Document};

final class Verification extends DTO
{
    public AdditionalDocument $additional_document;

    public Document $document;
}
