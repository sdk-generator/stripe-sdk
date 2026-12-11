<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post;

/**
 * secret_key_param
 *
 * This hash contains details about the mandate to create. This parameter can only be used with [`confirm=true`](https://docs.stripe.com/api/setup_intents/create#create_setup_intent-confirm).
 */
final class MandateDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'customer_acceptance',
    ];

    public \StripeSDK\DTOs\V1\SetupIntents\Post\MandateData\CustomerAcceptanceDTO $customer_acceptance;
}
