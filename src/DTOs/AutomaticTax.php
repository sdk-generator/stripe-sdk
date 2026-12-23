<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{DisabledReason3, Status2};

final class AutomaticTax extends DTO
{
    public ?DisabledReason3 $disabled_reason;

    #[Required]
    public bool $enabled;

    public ?ConnectAccountReference $liability;

    #[Length(max: 5000), NullableField]
    public ?string $provider;

    public ?Status2 $status;
}
