<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourcePrintContent extends DTO
{
    public TerminalReaderReaderResourceFileMetadata $image;

    #[Wire('type')]
    public const string TYPE = 'image';
}
