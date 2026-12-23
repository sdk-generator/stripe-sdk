<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetProductCatalogTrialOffersResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetProductCatalogTrialOffersResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
