<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyMobilepay extends DTO
{
    public PostPaymentMethodConfigurationsBodyMobilepayDisplayPreference $display_preference;
}
