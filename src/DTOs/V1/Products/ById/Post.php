<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ById;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Products\ById\Post\MarketingFeatures;
use \StripeSDK\DTOs\V1\Products\ById\Post\PackageDimensions\Option1;
use \StripeSDK\DTOs\V1\Products\ById\Post\TaxDetails\Option1 as TaxDetailsOption1;

final class Post extends DTO
{
    public bool $active;

    #[Length(max: 5000)]
    public string $default_price;

    public string $description;

    public StringMap $expand;

    public StringMap|string $images;

    public MarketingFeatures|string $marketing_features;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $name;

    public string|Option1 $package_dimensions;

    public bool $shippable;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public string $tax_code;

    public string|TaxDetailsOption1 $tax_details;

    public string $unit_label;

    public string $url;
}
