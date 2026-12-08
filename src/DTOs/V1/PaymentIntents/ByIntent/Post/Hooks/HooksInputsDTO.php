<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\Hooks;

/**
 * async_workflows_inputs_param
 */
final class HooksInputsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\Hooks\Inputs\InputsTaxDTO $tax;
}
