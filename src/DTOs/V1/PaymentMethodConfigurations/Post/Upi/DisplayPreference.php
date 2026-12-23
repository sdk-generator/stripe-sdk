<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\Upi;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethodConfigurations\Post\Upi\DisplayPreferencePreference;

final class DisplayPreference extends DTO
{
    public DisplayPreferencePreference $preference;
}
