<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersIssuingAuthorizationsAuthorizationIncrementBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $increment_amount;

    public bool $is_amount_controllable;
}
