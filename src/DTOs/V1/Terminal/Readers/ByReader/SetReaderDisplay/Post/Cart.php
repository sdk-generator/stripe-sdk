<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\SetReaderDisplay\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTerminalReadersReaderSetReaderDisplayBodyCartLineItems;

final class Cart extends DTO
{
    #[Required]
    public string $currency;

    #[Required]
    public PostTerminalReadersReaderSetReaderDisplayBodyCartLineItems $line_items;

    public int $tax;

    #[Required]
    public int $total;
}
