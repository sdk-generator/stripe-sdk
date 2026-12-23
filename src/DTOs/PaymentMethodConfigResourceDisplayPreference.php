<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Preference, Value};

final class PaymentMethodConfigResourceDisplayPreference extends DTO
{
    public ?bool $overridable;

    #[Required]
    public Preference $preference;

    #[Required]
    public Value $value;
}
