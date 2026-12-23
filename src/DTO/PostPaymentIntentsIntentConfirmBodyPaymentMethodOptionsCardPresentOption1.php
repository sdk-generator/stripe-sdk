<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod4;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardPresentOption1 extends DTO
{
    public CaptureMethod4 $capture_method;

    public bool $request_extended_authorization;

    public bool $request_incremental_authorization_support;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardPresentOption1Routing $routing;
}
