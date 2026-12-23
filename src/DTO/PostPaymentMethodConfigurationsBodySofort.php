<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodySofort extends DTO
{
    public PostPaymentMethodConfigurationsBodySofortDisplayPreference $display_preference;
}
