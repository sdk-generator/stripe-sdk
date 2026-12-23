<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\IneligibleReason;

final class IssuingCardApplePay extends DTO
{
    #[Required]
    public bool $eligible;

    public ?IneligibleReason $ineligible_reason;
}
