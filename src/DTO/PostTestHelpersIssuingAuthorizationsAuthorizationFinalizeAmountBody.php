<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersIssuingAuthorizationsAuthorizationFinalizeAmountBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public int $final_amount;

    public PostTestHelpersIssuingAuthorizationsAuthorizationFinalizeAmountBodyFleet $fleet;

    public PostTestHelpersIssuingAuthorizationsAuthorizationFinalizeAmountBodyFuel $fuel;
}
