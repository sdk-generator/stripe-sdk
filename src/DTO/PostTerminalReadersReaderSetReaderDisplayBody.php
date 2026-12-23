<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalReadersReaderSetReaderDisplayBody extends DTO
{
    public PostTerminalReadersReaderSetReaderDisplayBodyCart $cart;

    public StringMap $expand;

    #[Wire('type')]
    public const string TYPE = 'cart';
}
