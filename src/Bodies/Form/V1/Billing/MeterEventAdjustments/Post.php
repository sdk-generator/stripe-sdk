<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Billing\MeterEventAdjustments;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'cancel' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'event_name',
        'type',
    ];

    protected const array VALIDATION = [
        'event_name' => [
            'maxLength' => 100,
        ],
    ];

    /**
     * Specifies which event to cancel.
     */
    public \StripeSDK\DTOs\V1\Billing\MeterEventAdjustments\Post\MeterEventAdjustmentsCancelDTO $cancel;
    /**
     * The name of the meter event. Corresponds with the `event_name` field on a meter.
     */
    public string $event_name {
        set {
            $this->assigning('event_name', $value);
            $this->event_name = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Specifies whether to cancel a single event or a range of events for a time period. Time period cancellation is not supported yet.
     */
    public \StripeSDK\Enums\Type\EventAdjustmentEnum $type;
}
