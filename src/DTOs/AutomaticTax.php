<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AutomaticTaxDisabledReason, AutomaticTaxStatus};

final class AutomaticTax extends DTO
{
    public ?AutomaticTaxDisabledReason $disabled_reason;

    #[Required]
    public bool $enabled;

    public ?ConnectAccountReference $liability;

    #[Length(max: 5000), NullableField]
    public ?string $provider;

    public ?AutomaticTaxStatus $status;
}
