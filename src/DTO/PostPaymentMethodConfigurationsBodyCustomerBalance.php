<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyCustomerBalance extends DTO
{
    public PostPaymentMethodConfigurationsBodyCustomerBalanceDisplayPreference $display_preference;
}
