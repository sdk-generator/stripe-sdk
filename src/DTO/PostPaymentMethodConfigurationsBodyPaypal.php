<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPaypal extends DTO
{
    public PostPaymentMethodConfigurationsBodyPaypalDisplayPreference $display_preference;
}
