<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyEps extends DTO
{
    public PostPaymentMethodConfigurationsBodyEpsDisplayPreference $display_preference;
}
