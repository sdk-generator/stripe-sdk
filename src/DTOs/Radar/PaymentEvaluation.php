<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Radar;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{RadarPaymentEvaluationEvents, StringMap};
use \StripeSDK\DTOs\{
    InsightsResourcesPaymentEvaluationClientDeviceMetadata, InsightsResourcesPaymentEvaluationCustomerDetails,
    InsightsResourcesPaymentEvaluationOutcome, InsightsResourcesPaymentEvaluationPaymentDetails,
    InsightsResourcesPaymentEvaluationSignals
};
use \StripeSDK\Enums\Radar\PaymentEvaluationRecommendedAction;

final class PaymentEvaluation extends DTO
{
    public InsightsResourcesPaymentEvaluationClientDeviceMetadata $client_device_metadata_details;

    #[Required]
    public int $created_at;

    public InsightsResourcesPaymentEvaluationCustomerDetails $customer_details;

    #[Required]
    public RadarPaymentEvaluationEvents $events;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'radar.payment_evaluation';

    public ?InsightsResourcesPaymentEvaluationOutcome $outcome;

    public InsightsResourcesPaymentEvaluationPaymentDetails $payment_details;

    #[Required]
    public PaymentEvaluationRecommendedAction $recommended_action;

    #[Required]
    public InsightsResourcesPaymentEvaluationSignals $signals;
}
