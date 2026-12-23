<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Billing\Address;

final class Billing extends DTO
{
    #[Required]
    public Address $address;
}
