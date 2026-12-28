<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\SetReaderDisplay;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\SetReaderDisplay\Post\Cart;

final class Post extends DTO
{
    public Cart $cart;

    public StringMap $expand;

    #[Wire('type')]
    public const string TYPE = 'cart';
}
