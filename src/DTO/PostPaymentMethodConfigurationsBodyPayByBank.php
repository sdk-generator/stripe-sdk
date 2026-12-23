<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyPayByBank extends DTO
{
    public PostPaymentMethodConfigurationsBodyPayByBankDisplayPreference $display_preference;
}
