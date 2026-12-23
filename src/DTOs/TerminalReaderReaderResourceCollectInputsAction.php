<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{StringMap, TerminalReaderReaderResourceCollectInputsActionInputs};

final class TerminalReaderReaderResourceCollectInputsAction extends DTO
{
    #[Required]
    public TerminalReaderReaderResourceCollectInputsActionInputs $inputs;

    public ?StringMap $metadata;
}
