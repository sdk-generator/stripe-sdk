<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\ById\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\ById\Post\Owner\Address;

final class Owner extends DTO
{
    public Address $address;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $phone;
}
