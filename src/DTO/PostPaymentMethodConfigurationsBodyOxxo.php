<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyOxxo extends DTO
{
    public PostPaymentMethodConfigurationsBodyOxxoDisplayPreference $display_preference;
}
