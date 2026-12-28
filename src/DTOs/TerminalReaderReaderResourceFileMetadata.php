<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceFileMetadata extends DTO
{
    #[Required]
    public int $created_at;

    #[Required, Length(max: 5000)]
    public string $filename;

    #[Required]
    public int $size;

    #[Required, Length(max: 5000)]
    public string $type;
}
