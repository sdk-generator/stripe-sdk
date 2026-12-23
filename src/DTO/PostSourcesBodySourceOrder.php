<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSourcesBodySourceOrderItems;

final class PostSourcesBodySourceOrder extends DTO
{
    public PostSourcesBodySourceOrderItems $items;

    public PostSourcesBodySourceOrderShipping $shipping;
}
