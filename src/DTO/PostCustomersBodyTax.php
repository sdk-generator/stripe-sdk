<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ValidateLocation;

final class PostCustomersBodyTax extends DTO
{
    public string $ip_address;

    public ValidateLocation $validate_location;
}
