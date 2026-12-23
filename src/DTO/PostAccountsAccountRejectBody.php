<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{PayoutsAction, Reason15};

final class PostAccountsAccountRejectBody extends DTO
{
    public StringMap $expand;

    public PayoutsAction $payouts_action;

    #[Required]
    public Reason15 $reason;
}
