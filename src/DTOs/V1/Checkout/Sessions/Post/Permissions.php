<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\UpdateShippingDetails;

final class Permissions extends DTO
{
    public UpdateShippingDetails $update_shipping_details;
}
