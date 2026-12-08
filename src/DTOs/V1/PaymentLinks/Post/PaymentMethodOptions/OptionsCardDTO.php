<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions;

/**
 * card_payment_method_options_params
 */
final class OptionsCardDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions\Card\CardRestrictionsDTO $restrictions;
}
