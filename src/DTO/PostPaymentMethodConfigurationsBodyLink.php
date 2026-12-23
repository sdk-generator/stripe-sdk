<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyLink extends DTO
{
    public PostPaymentMethodConfigurationsBodyLinkDisplayPreference $display_preference;
}
