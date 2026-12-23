<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsConfigurationBodySepaDebit extends DTO
{
    public PostPaymentMethodConfigurationsConfigurationBodySepaDebitDisplayPreference $display_preference;
}
