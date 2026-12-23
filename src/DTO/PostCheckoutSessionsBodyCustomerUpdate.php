<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Display;

final class PostCheckoutSessionsBodyCustomerUpdate extends DTO
{
    public Display $address;

    public Display $name;

    public Display $shipping;
}
