<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Transfers\ByTransfer;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public string|stdClass $metadata;
}
