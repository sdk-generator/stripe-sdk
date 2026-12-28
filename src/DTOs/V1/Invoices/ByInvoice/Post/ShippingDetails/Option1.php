<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingDetails;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\ByInvoice\Post\ShippingDetails\Option1\Address;

final class Option1 extends DTO
{
    #[Required]
    public Address $address;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone;
}
