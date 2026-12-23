<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ValidateLocation;

final class Tax extends DTO
{
    public string $ip_address;

    public ValidateLocation $validate_location;
}
