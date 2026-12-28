<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentPagesCheckoutSessionPermissionsUpdateShippingDetails;

final class Permissions extends DTO
{
    public PaymentPagesCheckoutSessionPermissionsUpdateShippingDetails $update_shipping_details;
}
