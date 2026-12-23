<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyMultibanco extends DTO
{
    public PostPaymentMethodConfigurationsBodyMultibancoDisplayPreference $display_preference;
}
