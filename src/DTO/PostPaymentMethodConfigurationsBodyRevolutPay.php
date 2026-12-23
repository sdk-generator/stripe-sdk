<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyRevolutPay extends DTO
{
    public PostPaymentMethodConfigurationsBodyRevolutPayDisplayPreference $display_preference;
}
