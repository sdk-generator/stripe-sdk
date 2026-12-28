<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Products\Post\MarketingFeatures;
use \StripeSDK\DTOs\V1\Products\Post\{DefaultPriceData, PackageDimensions, TaxDetails};

final class Post extends DTO
{
    public bool $active;

    public DefaultPriceData $default_price_data;

    #[Length(max: 40000)]
    public string $description;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $id;

    public StringMap $images;

    public MarketingFeatures $marketing_features;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    public PackageDimensions $package_dimensions;

    public bool $shippable;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public string $tax_code;

    public TaxDetails $tax_details;

    #[Length(max: 12)]
    public string $unit_label;

    #[Length(max: 5000)]
    public string $url;
}
