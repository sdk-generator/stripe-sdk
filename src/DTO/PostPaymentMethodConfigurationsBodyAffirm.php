<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyAffirm extends DTO
{
    public PostPaymentMethodConfigurationsBodyAffirmDisplayPreference $display_preference;
}
