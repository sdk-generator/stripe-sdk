<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSubscriptionSchedulesBodyPauseSchedules, PostSubscriptionSchedulesBodyPhases, StringMap
};
use \StripeSDK\Enums\EndBehavior;

final class PostSubscriptionSchedulesBody extends DTO
{
    public PostSubscriptionSchedulesBodyBillingMode $billing_mode;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public PostSubscriptionSchedulesBodyDefaultSettings $default_settings;

    public EndBehavior $end_behavior;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $from_subscription;

    public string|stdClass $metadata;

    public PostSubscriptionSchedulesBodyPauseSchedules $pause_schedules;

    public PostSubscriptionSchedulesBodyPhases $phases;

    public int|string $start_date;
}
