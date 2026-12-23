<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSourcesSourceBodySourceOrderItems;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\SourceOrder\Shipping;

final class SourceOrder extends DTO
{
    public PostSourcesSourceBodySourceOrderItems $items;

    public Shipping $shipping;
}
