<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PermissionsUpdateShippingDetails;

final class Permissions extends DTO
{
    public PermissionsUpdateShippingDetails $update_shipping_details;
}
