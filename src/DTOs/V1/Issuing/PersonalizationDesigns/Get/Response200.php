<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\PersonalizationDesigns\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetIssuingPersonalizationDesignsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetIssuingPersonalizationDesignsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/issuing/personalization_designs'), Length(max: 5000)]
    public string $url;
}
