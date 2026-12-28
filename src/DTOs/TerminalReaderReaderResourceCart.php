<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TerminalReaderReaderResourceLineItemArray;

final class TerminalReaderReaderResourceCart extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public TerminalReaderReaderResourceLineItemArray $line_items;

    public ?int $tax;

    #[Required]
    public int $total;
}
