<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{Outcome3, SetupFutureUsage4};

final class PostPaymentRecordsReportPaymentBody extends DTO
{
    #[Required]
    public PostPaymentRecordsReportPaymentBodyAmountRequested $amount_requested;

    public PostPaymentRecordsReportPaymentBodyCanceled $canceled;

    public PostPaymentRecordsReportPaymentBodyCustomerDetails $customer_details;

    public SetupFutureUsage4 $customer_presence;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public PostPaymentRecordsReportPaymentBodyFailed $failed;

    public PostPaymentRecordsReportPaymentBodyGuaranteed $guaranteed;

    #[Required]
    public int $initiated_at;

    public string|stdClass $metadata;

    public Outcome3 $outcome;

    #[Required]
    public PostPaymentRecordsReportPaymentBodyPaymentMethodDetails $payment_method_details;

    public PostPaymentRecordsReportPaymentBodyProcessorDetails $processor_details;

    public PostPaymentRecordsReportPaymentBodyShippingDetails $shipping_details;
}
