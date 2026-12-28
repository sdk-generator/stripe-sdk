<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentMethodConfigResourceDisplayPreferencePreference, PaymentMethodConfigResourceDisplayPreferenceValue
};

final class PaymentMethodConfigResourceDisplayPreference extends DTO
{
    public ?bool $overridable;

    #[Required]
    public PaymentMethodConfigResourceDisplayPreferencePreference $preference;

    #[Required]
    public PaymentMethodConfigResourceDisplayPreferenceValue $value;
}
