<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionItems\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SubscriptionItemArray;

final class Response200 extends DTO
{
    #[Required]
    public SubscriptionItemArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/subscription_items'), Length(max: 5000)]
    public string $url;
}
