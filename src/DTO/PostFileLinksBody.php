<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostFileLinksBody extends DTO
{
    public StringMap $expand;

    public int $expires_at;

    #[Required, Length(max: 5000)]
    public string $file;

    public string|stdClass $metadata;
}
