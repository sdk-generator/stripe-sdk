<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetSubscriptionItemsResponse200Data;

final class GetSubscriptionItemsResponse200 extends DTO
{
    #[Required]
    public GetSubscriptionItemsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/subscription_items'), Length(max: 5000)]
    public string $url;
}
