<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type106;

final class PostPaymentRecordsReportPaymentBodyPaymentMethodDetails extends DTO
{
    public PostPaymentRecordsReportPaymentBodyPaymentMethodDetailsBillingDetails $billing_details;

    public PostPaymentRecordsReportPaymentBodyPaymentMethodDetailsCustom $custom;

    #[Length(max: 5000)]
    public string $payment_method;

    public Type106 $type;
}
