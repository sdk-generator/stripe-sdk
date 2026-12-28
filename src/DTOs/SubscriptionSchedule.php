<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    StringMap, SubscriptionSchedulePhaseConfigurationArray, SubscriptionSchedulesResourcePauseScheduleArray
};
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\Enums\{SubscriptionScheduleEndBehavior, SubscriptionScheduleStatus};

final class SubscriptionSchedule extends DTO
{
    #[Discriminator('deleted', ['true' => DeletedApplication::class], whenMissing: Application::class)]
    public string|Application|DeletedApplication|null $application;

    #[Required]
    public SubscriptionsResourceBillingMode $billing_mode;

    public ?int $canceled_at;

    public ?int $completed_at;

    #[Required]
    public int $created;

    public ?SubscriptionScheduleCurrentPhase $current_phase;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class), Required]
    public string|Customer|DeletedCustomer $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required]
    public SubscriptionSchedulesResourceDefaultSettings $default_settings;

    #[Required]
    public SubscriptionScheduleEndBehavior $end_behavior;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'subscription_schedule';

    public SubscriptionSchedulesResourcePauseScheduleArray $pause_schedules;

    #[Required]
    public SubscriptionSchedulePhaseConfigurationArray $phases;

    public ?int $released_at;

    #[Length(max: 5000), NullableField]
    public ?string $released_subscription;

    #[Required]
    public SubscriptionScheduleStatus $status;

    public string|Subscription|null $subscription;

    public string|TestClock|null $test_clock;
}
