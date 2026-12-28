<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\CollectedInformation\ShippingDetails;

final class CollectedInformation extends DTO
{
    public ShippingDetails $shipping_details;
}
