<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type111;

final class PostPaymentRecordsIdReportPaymentAttemptBodyPaymentMethodDetails extends DTO
{
    public PostPaymentRecordsIdReportPaymentAttemptBodyPaymentMethodDetailsBillingDetails $billing_details;

    public PostPaymentRecordsIdReportPaymentAttemptBodyPaymentMethodDetailsCustom $custom;

    #[Length(max: 5000)]
    public string $payment_method;

    public Type111 $type;
}
