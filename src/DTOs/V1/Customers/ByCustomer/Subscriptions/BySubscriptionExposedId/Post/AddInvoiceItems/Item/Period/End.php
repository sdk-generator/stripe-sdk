<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\AddInvoiceItems\Item\Period;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type118;

final class End extends DTO
{
    public int $timestamp;

    #[Required]
    public Type118 $type;
}
