<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData;
use \StripeSDK\Enums\V1\BillingPortal\Sessions\PostLocale;

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $configuration;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap $expand;

    public FlowData $flow_data;

    public PostLocale $locale;

    public string $on_behalf_of;

    public string $return_url;
}
