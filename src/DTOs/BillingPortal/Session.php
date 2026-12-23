<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\BillingPortal;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\PortalFlowsFlow;
use \StripeSDK\Enums\BillingPortal\SessionLocale;

final class Session extends DTO
{
    #[Required]
    public string|Configuration $configuration;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?PortalFlowsFlow $flow;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?SessionLocale $locale;

    #[Wire('object')]
    public const string OBJECT = 'billing_portal.session';

    #[Length(max: 5000), NullableField]
    public ?string $on_behalf_of;

    #[Length(max: 5000), NullableField]
    public ?string $return_url;

    #[Required, Length(max: 5000)]
    public string $url;
}
