<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSourcesSourceBodySourceOrderItems;

final class PostSourcesSourceBodySourceOrder extends DTO
{
    public PostSourcesSourceBodySourceOrderItems $items;

    public PostSourcesSourceBodySourceOrderShipping $shipping;
}
