<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TerminalReaderReaderResourceCartLineItems;

final class TerminalReaderReaderResourceCart extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public TerminalReaderReaderResourceCartLineItems $line_items;

    public ?int $tax;

    #[Required]
    public int $total;
}
