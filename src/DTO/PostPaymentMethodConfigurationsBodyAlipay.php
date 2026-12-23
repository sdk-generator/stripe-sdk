<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyAlipay extends DTO
{
    public PostPaymentMethodConfigurationsBodyAlipayDisplayPreference $display_preference;
}
