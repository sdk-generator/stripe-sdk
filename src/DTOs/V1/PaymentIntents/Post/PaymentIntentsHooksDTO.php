<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

/**
 * async_workflows_param
 *
 * Automations to be run during the PaymentIntent lifecycle
 */
final class PaymentIntentsHooksDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\Hooks\HooksInputsDTO $inputs;
}
