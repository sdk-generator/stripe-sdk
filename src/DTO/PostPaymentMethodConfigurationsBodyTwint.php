<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyTwint extends DTO
{
    public PostPaymentMethodConfigurationsBodyTwintDisplayPreference $display_preference;
}
