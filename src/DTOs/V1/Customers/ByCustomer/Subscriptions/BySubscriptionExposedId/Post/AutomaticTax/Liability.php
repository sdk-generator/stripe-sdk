<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\AutomaticTax;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ConnectAccountReferenceType;

final class Liability extends DTO
{
    public string $account;

    #[Required]
    public ConnectAccountReferenceType $type;
}
