<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyUsBankAccount extends DTO
{
    public PostPaymentMethodConfigurationsBodyUsBankAccountDisplayPreference $display_preference;
}
