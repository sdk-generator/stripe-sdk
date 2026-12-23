<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Outcome3;

final class PostPaymentRecordsIdReportPaymentAttemptBody extends DTO
{
    public PostPaymentRecordsIdReportPaymentAttemptBodyCanceled $canceled;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public PostPaymentRecordsIdReportPaymentAttemptBodyFailed $failed;

    public PostPaymentRecordsIdReportPaymentAttemptBodyGuaranteed $guaranteed;

    #[Required]
    public int $initiated_at;

    public string|stdClass $metadata;

    public Outcome3 $outcome;

    public PostPaymentRecordsIdReportPaymentAttemptBodyPaymentMethodDetails $payment_method_details;

    public PostPaymentRecordsIdReportPaymentAttemptBodyShippingDetails $shipping_details;
}
