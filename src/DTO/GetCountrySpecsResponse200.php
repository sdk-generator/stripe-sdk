<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetCountrySpecsResponse200Data;

final class GetCountrySpecsResponse200 extends DTO
{
    #[Required]
    public GetCountrySpecsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/country_specs'), Length(max: 5000)]
    public string $url;
}
