<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Customers\ByCustomer\Post\TaxValidateLocation;

final class Tax extends DTO
{
    public string $ip_address;

    public TaxValidateLocation $validate_location;
}
