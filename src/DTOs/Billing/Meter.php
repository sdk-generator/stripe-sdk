<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    BillingMeterResourceAggregationSettings, BillingMeterResourceBillingMeterStatusTransitions,
    BillingMeterResourceBillingMeterValue, BillingMeterResourceCustomerMappingSettings
};
use \StripeSDK\Enums\FeedbackOptionStatus;
use \StripeSDK\Enums\Billing\MeterEventTimeWindow;

final class Meter extends DTO
{
    #[Required]
    public int $created;

    #[Required]
    public BillingMeterResourceCustomerMappingSettings $customer_mapping;

    #[Required]
    public BillingMeterResourceAggregationSettings $default_aggregation;

    #[Required, Length(max: 5000)]
    public string $display_name;

    #[Required, Length(max: 5000)]
    public string $event_name;

    public ?MeterEventTimeWindow $event_time_window;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.meter';

    #[Required]
    public FeedbackOptionStatus $status;

    #[Required]
    public BillingMeterResourceBillingMeterStatusTransitions $status_transitions;

    #[Required]
    public int $updated;

    #[Required]
    public BillingMeterResourceBillingMeterValue $value_settings;
}
