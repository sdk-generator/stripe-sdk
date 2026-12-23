<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyBlik extends DTO
{
    public PostPaymentMethodConfigurationsBodyBlikDisplayPreference $display_preference;
}
