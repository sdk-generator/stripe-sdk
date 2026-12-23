<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSourcesBodySourceOrderItems;
use \StripeSDK\DTOs\V1\Sources\Post\SourceOrder\Shipping;

final class SourceOrder extends DTO
{
    public PostSourcesBodySourceOrderItems $items;

    public Shipping $shipping;
}
