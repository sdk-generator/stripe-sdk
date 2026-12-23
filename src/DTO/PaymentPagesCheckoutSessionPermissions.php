<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\UpdateShippingDetails;

final class PaymentPagesCheckoutSessionPermissions extends DTO
{
    public ?UpdateShippingDetails $update_shipping_details;
}
