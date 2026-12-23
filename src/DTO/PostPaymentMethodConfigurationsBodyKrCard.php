<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyKrCard extends DTO
{
    public PostPaymentMethodConfigurationsBodyKrCardDisplayPreference $display_preference;
}
