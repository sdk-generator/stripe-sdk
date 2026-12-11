<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions;

/**
 * card_payment_method_options_update_params
 */
final class OptionsCardDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Card\CardRestrictionsDTO|\SDKGenerator\Runtime\Clear $restrictions;
}
