<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodStartType;

final class SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodStart extends DTO
{
    public int $timestamp;

    #[Required]
    public SubscriptionSchedulesResourceInvoiceItemPeriodResourcePeriodStartType $type;
}
