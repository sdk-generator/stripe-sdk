<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TerminalReaderReaderResourceChoiceArray;

final class TerminalReaderReaderResourceSelection extends DTO
{
    #[Required]
    public TerminalReaderReaderResourceChoiceArray $choices;

    #[Length(max: 5000), NullableField]
    public ?string $id;

    #[Length(max: 5000), NullableField]
    public ?string $text;
}
