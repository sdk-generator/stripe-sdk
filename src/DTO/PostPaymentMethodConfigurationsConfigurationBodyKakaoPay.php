<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodyKakaoPay extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodyKakaoPayDisplayPreference $display_preference;
}
