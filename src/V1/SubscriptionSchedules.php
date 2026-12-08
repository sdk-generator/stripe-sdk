<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class SubscriptionSchedules extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/subscription_schedules [operationId: GetSubscriptionSchedules] */
    /**
     * List all schedules
     *
     * <p>Retrieves the list of your subscription schedules.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\SubscriptionSchedules\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\SubscriptionSchedules\Get $query = null): \StripeSDK\Responses\V1\SubscriptionSchedules\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\SubscriptionSchedules::class)->get($body, $query);
    }

    /** POST /v1/subscription_schedules [operationId: PostSubscriptionSchedules] */
    /**
     * Create a schedule
     *
     * <p>Creates a new subscription schedule object. Each customer can have up to 500 active or scheduled subscriptions.</p>
     */
    public static function post(\StripeSDK\Bodies\Form\V1\SubscriptionSchedules\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Subscription\Schedule|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\SubscriptionSchedules::class)->post($body);
    }

    /** GET /v1/subscription_schedules/{schedule} [operationId: GetSubscriptionSchedulesSchedule] */
    /**
     * Retrieve a schedule
     *
     * <p>Retrieves the details of an existing subscription schedule. You only need to supply the unique subscription schedule identifier that was returned upon subscription schedule creation.</p>
     */
    public static function getBySchedule(string $schedule, \StripeSDK\Bodies\Form\V1\SubscriptionSchedules\BySchedule\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\SubscriptionSchedules\BySchedule\Get $query = null): \StripeSDK\DTOs\Subscription\Schedule|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\SubscriptionSchedules::class)->getBySchedule($schedule, $body, $query);
    }

    /** POST /v1/subscription_schedules/{schedule} [operationId: PostSubscriptionSchedulesSchedule] */
    /**
     * Update a schedule
     *
     * <p>Updates an existing subscription schedule.</p>
     */
    public static function postBySchedule(string $schedule, \StripeSDK\Bodies\Form\V1\SubscriptionSchedules\BySchedule\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Subscription\Schedule|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\SubscriptionSchedules::class)->postBySchedule($schedule, $body);
    }
}
