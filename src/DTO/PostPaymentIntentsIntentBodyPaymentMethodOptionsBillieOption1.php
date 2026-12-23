<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CaptureMethod5;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsBillieOption1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public string|PostPaymentIntentsIntentBodyPaymentMethodOptionsBillieOption1CompanyDetailsOption1 $company_details;

    #[Length(max: 5000)]
    public string $reference;
}
