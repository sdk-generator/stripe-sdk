<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetBillingPortalConfigurationsResponse200Data;

final class GetBillingPortalConfigurationsResponse200 extends DTO
{
    #[Required]
    public GetBillingPortalConfigurationsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/billing_portal/configurations'), Length(max: 5000)]
    public string $url;
}
