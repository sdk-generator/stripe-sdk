<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Billie\Option1\CompanyDetails\Option1 as Option12;
use \StripeSDK\Enums\CaptureMethod5;

final class Option1 extends DTO
{
    public CaptureMethod5 $capture_method;

    public string|Option12 $company_details;

    #[Length(max: 5000)]
    public string $reference;
}
