<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ReportPayment;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentRecords\ReportPayment\Post\{
    AmountRequested, Canceled, CustomerDetails, Failed, Guaranteed, PaymentMethodDetails, ProcessorDetails,
    ShippingDetails
};
use \StripeSDK\Enums\InsightsResourcesPaymentEvaluationMoneyMovementCardCustomerPresence;
use \StripeSDK\Enums\V1\PaymentRecords\ById\ReportPaymentAttempt\PostOutcome;

final class Post extends DTO
{
    #[Required]
    public AmountRequested $amount_requested;

    public Canceled $canceled;

    public CustomerDetails $customer_details;

    public InsightsResourcesPaymentEvaluationMoneyMovementCardCustomerPresence $customer_presence;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    public Failed $failed;

    public Guaranteed $guaranteed;

    #[Required]
    public int $initiated_at;

    public string|stdClass $metadata;

    public PostOutcome $outcome;

    #[Required]
    public PaymentMethodDetails $payment_method_details;

    public ProcessorDetails $processor_details;

    public ShippingDetails $shipping_details;
}
