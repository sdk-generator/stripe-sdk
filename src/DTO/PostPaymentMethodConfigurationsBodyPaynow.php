<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPaynow extends DTO
{
    public PostPaymentMethodConfigurationsBodyPaynowDisplayPreference $display_preference;
}
