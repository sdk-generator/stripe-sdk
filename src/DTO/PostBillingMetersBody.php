<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\EventTimeWindow;

final class PostBillingMetersBody extends DTO
{
    public PostBillingMetersBodyCustomerMapping $customer_mapping;

    #[Required]
    public PostBillingMetersBodyDefaultAggregation $default_aggregation;

    #[Required, Length(max: 250)]
    public string $display_name;

    #[Required, Length(max: 100)]
    public string $event_name;

    public EventTimeWindow $event_time_window;

    public StringMap $expand;

    public PostBillingMetersBodyValueSettings $value_settings;
}
