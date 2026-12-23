<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyUpi extends DTO
{
    public PostPaymentMethodConfigurationsBodyUpiDisplayPreference $display_preference;
}
