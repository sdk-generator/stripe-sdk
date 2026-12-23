<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\Satispay;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethodConfigurations\Post\Satispay\DisplayPreferencePreference;

final class DisplayPreference extends DTO
{
    public DisplayPreferencePreference $preference;
}
