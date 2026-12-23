<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerBankAccountsIdBodyOwner extends DTO
{
    public PostCustomersCustomerBankAccountsIdBodyOwnerAddress $address;

    public string $email;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $phone;
}
