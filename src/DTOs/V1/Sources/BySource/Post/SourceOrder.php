<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Sources\BySource\Post\SourceOrder\Items;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder\Shipping;

final class SourceOrder extends DTO
{
    public Items $items;

    public Shipping $shipping;
}
