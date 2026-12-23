<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\{
    Canceled, Failed, Guaranteed, PaymentMethodDetails, ShippingDetails
};
use \StripeSDK\Enums\V1\PaymentRecords\ById\ReportPaymentAttempt\PostOutcome;

final class Post extends DTO
{
    public Canceled $canceled;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public Failed $failed;

    public Guaranteed $guaranteed;

    #[Required]
    public int $initiated_at;

    public string|stdClass $metadata;

    public PostOutcome $outcome;

    public PaymentMethodDetails $payment_method_details;

    public ShippingDetails $shipping_details;
}
