<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyAcssDebit extends DTO
{
    public PostPaymentMethodConfigurationsBodyAcssDebitDisplayPreference $display_preference;
}
