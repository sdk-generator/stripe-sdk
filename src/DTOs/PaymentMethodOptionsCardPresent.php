<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod4;

final class PaymentMethodOptionsCardPresent extends DTO
{
    public CaptureMethod4 $capture_method;

    public ?bool $request_extended_authorization;

    public ?bool $request_incremental_authorization_support;

    public PaymentMethodOptionsCardPresentRouting $routing;
}
