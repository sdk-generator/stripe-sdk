<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\Meters;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Billing\Meters\Post\{CustomerMapping, DefaultAggregation, ValueSettings};
use \StripeSDK\Enums\V1\Billing\Meters\PostEventTimeWindow;

final class Post extends DTO
{
    public CustomerMapping $customer_mapping;

    #[Required]
    public DefaultAggregation $default_aggregation;

    #[Required, Length(max: 250)]
    public string $display_name;

    #[Required, Length(max: 100)]
    public string $event_name;

    public PostEventTimeWindow $event_time_window;

    public StringMap $expand;

    public ValueSettings $value_settings;
}
