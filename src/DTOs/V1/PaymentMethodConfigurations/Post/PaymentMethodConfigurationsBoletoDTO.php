<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post;

/**
 * payment_method_param
 *
 * Boleto is an official (regulated by the Central Bank of Brazil) payment method in Brazil. Check this [page](https://docs.stripe.com/payments/boleto) for more details.
 */
final class PaymentMethodConfigurationsBoletoDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\Post\Boleto\DisplayPreferenceDTO $display_preference;
}
