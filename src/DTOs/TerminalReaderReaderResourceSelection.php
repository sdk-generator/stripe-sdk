<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TerminalReaderReaderResourceSelectionChoices;

final class TerminalReaderReaderResourceSelection extends DTO
{
    #[Required]
    public TerminalReaderReaderResourceSelectionChoices $choices;

    #[Length(max: 5000), NullableField]
    public ?string $id;

    #[Length(max: 5000), NullableField]
    public ?string $text;
}
