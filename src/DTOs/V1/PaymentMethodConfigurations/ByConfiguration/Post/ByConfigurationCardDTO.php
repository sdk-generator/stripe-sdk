<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post;

/**
 * payment_method_param
 *
 * Cards are a popular way for consumers and businesses to pay online or in person. Stripe supports global and local card networks.
 */
final class ByConfigurationCardDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethodConfigurations\ByConfiguration\Post\Card\DisplayPreferenceDTO $display_preference;
}
