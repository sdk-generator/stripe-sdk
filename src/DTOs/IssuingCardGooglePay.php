<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IssuingCardGooglePayIneligibleReason;

final class IssuingCardGooglePay extends DTO
{
    #[Required]
    public bool $eligible;

    public ?IssuingCardGooglePayIneligibleReason $ineligible_reason;
}
