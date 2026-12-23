<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyCartesBancaires extends DTO
{
    public PostPaymentMethodConfigurationsBodyCartesBancairesDisplayPreference $display_preference;
}
