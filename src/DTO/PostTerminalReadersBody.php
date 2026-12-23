<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalReadersBody extends DTO
{
    public StringMap $expand;

    #[Length(max: 5000)]
    public string $label;

    #[Length(max: 5000)]
    public string $location;

    public string|stdClass $metadata;

    #[Required, Length(max: 5000)]
    public string $registration_code;
}
