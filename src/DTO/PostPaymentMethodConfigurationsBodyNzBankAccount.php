<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyNzBankAccount extends DTO
{
    public PostPaymentMethodConfigurationsBodyNzBankAccountDisplayPreference $display_preference;
}
