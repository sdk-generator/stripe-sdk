<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetWebhookEndpointsResponse200Data;

final class GetWebhookEndpointsResponse200 extends DTO
{
    #[Required]
    public GetWebhookEndpointsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/webhook_endpoints'), Length(max: 5000)]
    public string $url;
}
