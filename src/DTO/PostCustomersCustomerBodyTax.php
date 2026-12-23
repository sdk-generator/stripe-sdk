<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ValidateLocation2;

final class PostCustomersCustomerBodyTax extends DTO
{
    public string $ip_address;

    public ValidateLocation2 $validate_location;
}
