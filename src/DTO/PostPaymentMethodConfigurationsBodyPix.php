<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPix extends DTO
{
    public PostPaymentMethodConfigurationsBodyPixDisplayPreference $display_preference;
}
