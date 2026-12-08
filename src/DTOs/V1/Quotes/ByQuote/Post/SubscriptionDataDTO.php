<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Quotes\ByQuote\Post;

/**
 * subscription_data_update_params
 *
 * When creating a subscription or subscription schedule, the specified configuration data will be used. There must be at least one line item with a recurring price for a subscription or subscription schedule to be created. A subscription schedule is created if `subscription_data[effective_date]` is present and in the future, otherwise a subscription is created.
 */
final class SubscriptionDataDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\DataDescriptionDTO $description;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\EffectiveDateDTO $effective_date;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\DataMetadataMap $metadata;
    public \StripeSDK\DTOs\V1\Quotes\ByQuote\Post\SubscriptionData\PeriodDaysDTO $trial_period_days;
}
