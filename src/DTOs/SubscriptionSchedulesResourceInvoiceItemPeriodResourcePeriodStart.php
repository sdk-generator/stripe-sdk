<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type70;

final class SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodStart extends DTO
{
    public int $timestamp;

    #[Required]
    public Type70 $type;
}
