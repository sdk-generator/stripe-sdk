<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Address, Name2, Shipping};

final class PostCheckoutSessionsBodyCustomerUpdate extends DTO
{
    public Address $address;

    public Name2 $name;

    public Shipping $shipping;
}
