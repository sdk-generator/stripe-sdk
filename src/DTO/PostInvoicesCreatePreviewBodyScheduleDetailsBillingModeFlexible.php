<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ProrationDiscounts;

final class PostInvoicesCreatePreviewBodyScheduleDetailsBillingModeFlexible extends DTO
{
    public ProrationDiscounts $proration_discounts;
}
