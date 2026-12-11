<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\SubscriptionSchedules\BySchedule\Release;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Keep any cancellation on the subscription that the schedule has set
     */
    public bool $preserve_cancel_date;
}
