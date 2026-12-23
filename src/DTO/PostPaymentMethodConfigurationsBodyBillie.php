<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyBillie extends DTO
{
    public PostPaymentMethodConfigurationsBodyBillieDisplayPreference $display_preference;
}
