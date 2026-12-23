<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Style;

final class TerminalReaderReaderResourceChoice extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $id;

    public ?Style $style;

    #[Required, Length(max: 5000)]
    public string $text;
}
