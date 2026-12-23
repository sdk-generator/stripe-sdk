<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TerminalReaderReaderResourceInputToggles;
use \StripeSDK\Enums\TerminalReaderReaderResourceInputType;

final class TerminalReaderReaderResourceInput extends DTO
{
    public ?TerminalReaderReaderResourceCustomText $custom_text;

    public TerminalReaderReaderResourceEmail $email;

    public TerminalReaderReaderResourceNumeric $numeric;

    public TerminalReaderReaderResourcePhone $phone;

    public ?bool $required;

    public TerminalReaderReaderResourceSelection $selection;

    public TerminalReaderReaderResourceSignature $signature;

    public bool $skipped;

    public TerminalReaderReaderResourceText $text;

    public ?TerminalReaderReaderResourceInputToggles $toggles;

    #[Required]
    public TerminalReaderReaderResourceInputType $type;
}
