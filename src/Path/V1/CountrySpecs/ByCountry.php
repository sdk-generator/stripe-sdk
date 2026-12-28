<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\CountrySpecs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByCountry extends UriParams
{
    #[Length(max: 5000)]
    public string $country;
}
