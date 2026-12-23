<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodySunbit extends DTO
{
    public PostPaymentMethodConfigurationsBodySunbitDisplayPreference $display_preference;
}
