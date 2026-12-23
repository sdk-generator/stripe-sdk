<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsBodyPaymentMethodOptionsCardOption1ThreeDSecureNetworkOptions extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsCardOption1ThreeDSecureNetworkOptionsCartesBancaires $cartes_bancaires;
}
