<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{DefaultValue, Value2};

final class TerminalReaderReaderResourceToggle extends DTO
{
    public ?DefaultValue $default_value;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $title;

    public ?Value2 $value;
}
