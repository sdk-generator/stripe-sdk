<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\CustomerSessions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\CustomerSessions\Post\Components;

final class Post extends DTO
{
    #[Required]
    public Components $components;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap $expand;
}
