<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1\Routing;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CardPresent\Option1CaptureMethod;

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    public bool $request_extended_authorization;

    public bool $request_incremental_authorization_support;

    public Routing $routing;
}
