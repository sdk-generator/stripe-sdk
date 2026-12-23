<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalReadersReaderBody extends DTO
{
    public StringMap $expand;

    public string $label;

    public string|stdClass $metadata;
}
