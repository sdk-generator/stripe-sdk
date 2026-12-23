<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetTreasuryOutboundPaymentsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetTreasuryOutboundPaymentsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/treasury/outbound_payments'), Length(max: 5000)]
    public string $url;
}
