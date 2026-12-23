<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTerminalReadersReaderSetReaderDisplayBodyCartLineItems;

final class PostTerminalReadersReaderSetReaderDisplayBodyCart extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public PostTerminalReadersReaderSetReaderDisplayBodyCartLineItems $line_items;

    public int $tax;

    #[Required]
    public int $total;
}
