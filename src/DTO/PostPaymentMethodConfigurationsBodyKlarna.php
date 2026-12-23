<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyKlarna extends DTO
{
    public PostPaymentMethodConfigurationsBodyKlarnaDisplayPreference $display_preference;
}
