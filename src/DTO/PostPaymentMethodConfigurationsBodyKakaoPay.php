<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyKakaoPay extends DTO
{
    public PostPaymentMethodConfigurationsBodyKakaoPayDisplayPreference $display_preference;
}
