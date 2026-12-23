<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyCard extends DTO
{
    public PostPaymentMethodConfigurationsBodyCardDisplayPreference $display_preference;
}
