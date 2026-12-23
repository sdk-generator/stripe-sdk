<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type110;

final class PostSubscriptionsSubscriptionPauseBodyBillForUnusedTimeFrom extends DTO
{
    #[Required]
    public Type110 $type;
}
