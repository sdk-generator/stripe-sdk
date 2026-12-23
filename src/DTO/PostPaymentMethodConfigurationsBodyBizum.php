<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyBizum extends DTO
{
    public PostPaymentMethodConfigurationsBodyBizumDisplayPreference $display_preference;
}
