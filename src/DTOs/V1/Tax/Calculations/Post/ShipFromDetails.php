<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Calculations\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Calculations\Post\ShipFromDetails\Address;

final class ShipFromDetails extends DTO
{
    #[Required]
    public Address $address;
}
