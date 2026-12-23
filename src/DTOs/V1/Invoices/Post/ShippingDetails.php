<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\Post\ShippingDetails\Address;

final class ShippingDetails extends DTO
{
    #[Required]
    public Address $address;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone;
}
