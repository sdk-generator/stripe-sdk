<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodySwish extends DTO
{
    public PostPaymentMethodConfigurationsBodySwishDisplayPreference $display_preference;
}
