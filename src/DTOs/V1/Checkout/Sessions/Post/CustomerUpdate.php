<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Address, Name2, Shipping};

final class CustomerUpdate extends DTO
{
    public Address $address;

    public Name2 $name;

    public Shipping $shipping;
}
