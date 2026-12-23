<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Reject;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{PayoutsAction, Reason15};

final class Post extends DTO
{
    public StringMap $expand;

    public PayoutsAction $payouts_action;

    #[Required]
    public Reason15 $reason;
}
