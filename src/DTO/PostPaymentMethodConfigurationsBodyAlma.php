<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyAlma extends DTO
{
    public PostPaymentMethodConfigurationsBodyAlmaDisplayPreference $display_preference;
}
