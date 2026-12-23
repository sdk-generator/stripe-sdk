<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preference;

final class PostPaymentMethodConfigurationsConfigurationBodyCartesBancairesDisplayPreference extends DTO
{
    public Preference $preference;
}
