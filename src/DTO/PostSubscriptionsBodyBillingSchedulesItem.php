<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSubscriptionsBodyBillingSchedulesItemAppliesTo;

final class PostSubscriptionsBodyBillingSchedulesItem extends DTO
{
    public PostSubscriptionsBodyBillingSchedulesItemAppliesTo $applies_to;

    #[Required]
    public PostSubscriptionsBodyBillingSchedulesItemBillUntil $bill_until;

    #[Length(max: 200)]
    public string $key;
}
