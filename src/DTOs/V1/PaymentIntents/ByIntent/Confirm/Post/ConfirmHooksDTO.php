<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post;

/**
 * async_workflows_param
 *
 * Automations to be run during the PaymentIntent lifecycle
 */
final class ConfirmHooksDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\Hooks\HooksInputsDTO $inputs;
}
