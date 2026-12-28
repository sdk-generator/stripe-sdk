<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\FrMealVoucherConecs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodConfigResourceDisplayPreferencePreference;

final class DisplayPreference extends DTO
{
    public PaymentMethodConfigResourceDisplayPreferencePreference $preference;
}
