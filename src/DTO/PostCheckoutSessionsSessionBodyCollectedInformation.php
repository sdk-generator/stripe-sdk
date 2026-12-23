<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostCheckoutSessionsSessionBodyCollectedInformation extends DTO
{
    public PostCheckoutSessionsSessionBodyCollectedInformationShippingDetails $shipping_details;
}
