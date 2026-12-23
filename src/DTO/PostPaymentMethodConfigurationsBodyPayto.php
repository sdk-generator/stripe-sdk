<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPayto extends DTO
{
    public PostPaymentMethodConfigurationsBodyPaytoDisplayPreference $display_preference;
}
