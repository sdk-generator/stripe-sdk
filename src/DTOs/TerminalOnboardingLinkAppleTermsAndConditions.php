<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TerminalOnboardingLinkAppleTermsAndConditions extends DTO
{
    public ?bool $allow_relinking;

    #[Required, Length(max: 5000)]
    public string $merchant_display_name;
}
