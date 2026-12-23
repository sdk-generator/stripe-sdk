<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostSetupIntentsBodyPaymentMethodOptionsCardThreeDSecureNetworkOptions extends DTO
{
    public PostSetupIntentsBodyPaymentMethodOptionsCardThreeDSecureNetworkOptionsCartesBancaires $cartes_bancaires;
}
