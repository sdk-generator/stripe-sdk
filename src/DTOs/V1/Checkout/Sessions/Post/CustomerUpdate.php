<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\{CustomerUpdateAddress, CustomerUpdateName, CustomerUpdateShipping};

final class CustomerUpdate extends DTO
{
    public CustomerUpdateAddress $address;

    public CustomerUpdateName $name;

    public CustomerUpdateShipping $shipping;
}
