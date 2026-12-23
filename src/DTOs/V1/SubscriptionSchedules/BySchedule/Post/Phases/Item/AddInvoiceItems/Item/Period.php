<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AddInvoiceItems\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AddInvoiceItems\Item\Period\{End, Start};

final class Period extends DTO
{
    #[Required]
    public End $end;

    #[Required]
    public Start $start;
}
