<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preference;

final class PostPaymentMethodConfigurationsBodyZipDisplayPreference extends DTO
{
    public Preference $preference;
}
