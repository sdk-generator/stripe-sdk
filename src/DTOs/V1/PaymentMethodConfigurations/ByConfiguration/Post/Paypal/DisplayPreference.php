<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\Paypal;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethodConfigurations\ByConfiguration\Post\Paypal\DisplayPreferencePreference;

final class DisplayPreference extends DTO
{
    public DisplayPreferencePreference $preference;
}
