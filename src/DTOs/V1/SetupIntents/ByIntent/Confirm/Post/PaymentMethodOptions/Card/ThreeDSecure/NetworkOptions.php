<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure\NetworkOptions\CartesBancaires;

final class NetworkOptions extends DTO
{
    public CartesBancaires $cartes_bancaires;
}
