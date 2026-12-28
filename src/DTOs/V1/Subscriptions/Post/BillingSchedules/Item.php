<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\Post\BillingSchedules;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Subscriptions\Post\BillingSchedules\Item\AppliesTo;
use \StripeSDK\DTOs\V1\Subscriptions\Post\BillingSchedules\Item\BillUntil;

final class Item extends DTO
{
    public AppliesTo $applies_to;

    #[Required]
    public BillUntil $bill_until;

    #[Length(max: 200)]
    public string $key;
}
