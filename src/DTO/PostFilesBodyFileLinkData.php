<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostFilesBodyFileLinkData extends DTO
{
    #[Required]
    public bool $create;

    public int $expires_at;

    public string|stdClass $metadata;
}
