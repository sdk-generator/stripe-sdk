<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesBodyPauseSchedules, PostSubscriptionSchedulesBodyPhases, StringMap
};
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\{BillingMode, DefaultSettings};
use \StripeSDK\Enums\V1\SubscriptionSchedules\PostEndBehavior;

final class Post extends DTO
{
    public BillingMode $billing_mode;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public DefaultSettings $default_settings;

    public PostEndBehavior $end_behavior;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $from_subscription;

    public string|stdClass $metadata;

    public PostSubscriptionSchedulesBodyPauseSchedules $pause_schedules;

    public PostSubscriptionSchedulesBodyPhases $phases;

    public int|string $start_date;
}
