<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentMethodOptionsCardPresentCaptureMethod;

final class PaymentMethodOptionsCardPresent extends DTO
{
    public PaymentMethodOptionsCardPresentCaptureMethod $capture_method;

    public ?bool $request_extended_authorization;

    public ?bool $request_incremental_authorization_support;

    public PaymentMethodOptionsCardPresentRouting $routing;
}
