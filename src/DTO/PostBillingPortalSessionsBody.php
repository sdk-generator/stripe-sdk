<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Locale;

final class PostBillingPortalSessionsBody extends DTO
{
    #[Length(max: 5000)]
    public string $configuration;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap $expand;

    public PostBillingPortalSessionsBodyFlowData $flow_data;

    public Locale $locale;

    public string $on_behalf_of;

    public string $return_url;
}
