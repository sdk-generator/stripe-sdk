<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{TerminalReaderReaderResourceToggleDefaultValue, TerminalReaderReaderResourceToggleValue};

final class TerminalReaderReaderResourceToggle extends DTO
{
    public ?TerminalReaderReaderResourceToggleDefaultValue $default_value;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $title;

    public ?TerminalReaderReaderResourceToggleValue $value;
}
