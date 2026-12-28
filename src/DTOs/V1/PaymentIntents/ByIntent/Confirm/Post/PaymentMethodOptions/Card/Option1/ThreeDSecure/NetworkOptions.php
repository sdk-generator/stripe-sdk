<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\ThreeDSecure;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\ThreeDSecure\NetworkOptions\CartesBancaires;

final class NetworkOptions extends DTO
{
    public CartesBancaires $cartes_bancaires;
}
