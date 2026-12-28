<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Files\Post;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FileLinkData extends DTO
{
    #[Required]
    public bool $create;

    public int $expires_at;

    public string|stdClass $metadata;
}
