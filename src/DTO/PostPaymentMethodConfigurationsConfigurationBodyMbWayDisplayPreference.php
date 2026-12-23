<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preference;

final class PostPaymentMethodConfigurationsConfigurationBodyMbWayDisplayPreference extends DTO
{
    public Preference $preference;
}
