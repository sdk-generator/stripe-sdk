<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ValidateLocation2;

final class Tax extends DTO
{
    public string $ip_address;

    public ValidateLocation2 $validate_location;
}
