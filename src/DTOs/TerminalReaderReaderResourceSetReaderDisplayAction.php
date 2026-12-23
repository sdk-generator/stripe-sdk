<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class TerminalReaderReaderResourceSetReaderDisplayAction extends DTO
{
    public ?TerminalReaderReaderResourceCart $cart;

    #[Wire('type')]
    public const string TYPE = 'cart';
}
