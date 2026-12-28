<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, TerminalReaderReaderResourceInputArray};

final class TerminalReaderReaderResourceCollectInputsAction extends DTO
{
    #[Required]
    public TerminalReaderReaderResourceInputArray $inputs;

    public ?StringMap $metadata;
}
