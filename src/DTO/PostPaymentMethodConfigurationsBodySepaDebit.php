<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodySepaDebit extends DTO
{
    public PostPaymentMethodConfigurationsBodySepaDebitDisplayPreference $display_preference;
}
