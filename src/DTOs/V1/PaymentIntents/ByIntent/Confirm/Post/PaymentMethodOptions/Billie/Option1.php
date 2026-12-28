<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie\Option1\CompanyDetails\Option1 as CompanyDetailsOption1;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie\Option1CaptureMethod;

final class Option1 extends DTO
{
    public Option1CaptureMethod $capture_method;

    public string|CompanyDetailsOption1 $company_details;

    #[Length(max: 5000)]
    public string $reference;
}
