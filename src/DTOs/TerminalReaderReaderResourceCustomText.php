<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceCustomText extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $skip_button;

    #[Length(max: 5000), NullableField]
    public ?string $submit_button;

    #[Length(max: 5000), NullableField]
    public ?string $title;
}
