<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\PaymentMethodDetails\{BillingDetails, Custom};
use \StripeSDK\Enums\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\PaymentMethodDetailsType;

final class PaymentMethodDetails extends DTO
{
    public BillingDetails $billing_details;

    public Custom $custom;

    #[Length(max: 5000)]
    public string $payment_method;

    public PaymentMethodDetailsType $type;
}
