<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostProductsBodyMarketingFeatures, StringMap};

final class PostProductsBody extends DTO
{
    public bool $active;

    public PostProductsBodyDefaultPriceData $default_price_data;

    #[Length(max: 40000)]
    public string $description;

    public StringMap $expand;

    #[Length(max: 5000)]
    public string $id;

    public StringMap $images;

    public PostProductsBodyMarketingFeatures $marketing_features;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    public PostProductsBodyPackageDimensions $package_dimensions;

    public bool $shippable;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public string $tax_code;

    public PostProductsBodyTaxDetails $tax_details;

    #[Length(max: 12)]
    public string $unit_label;

    #[Length(max: 5000)]
    public string $url;
}
