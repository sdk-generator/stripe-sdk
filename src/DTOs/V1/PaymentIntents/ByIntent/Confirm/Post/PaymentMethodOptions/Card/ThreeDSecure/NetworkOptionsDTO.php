<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure;

/**
 * network_options_param
 */
final class NetworkOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\ThreeDSecure\NetworkOptions\CartesBancairesDTO $cartes_bancaires;
}
