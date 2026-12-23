<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Reject;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Accounts\ByAccount\Reject\{PostPayoutsAction, PostReason};

final class Post extends DTO
{
    public StringMap $expand;

    public PostPayoutsAction $payouts_action;

    #[Required]
    public PostReason $reason;
}
