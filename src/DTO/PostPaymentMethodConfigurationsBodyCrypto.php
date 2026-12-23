<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentMethodConfigurationsBodyCrypto extends DTO
{
    public PostPaymentMethodConfigurationsBodyCryptoDisplayPreference $display_preference;
}
