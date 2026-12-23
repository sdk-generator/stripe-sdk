<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyIdeal extends DTO
{
    public PostPaymentMethodConfigurationsBodyIdealDisplayPreference $display_preference;
}
