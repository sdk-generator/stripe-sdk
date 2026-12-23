<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostProductsIdBodyMarketingFeatures, StringMap};

final class PostProductsIdBody extends DTO
{
    public bool $active;

    #[Length(max: 5000)]
    public string $default_price;

    public string $description;

    public StringMap $expand;

    public StringMap|string $images;

    public PostProductsIdBodyMarketingFeatures|string $marketing_features;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $name;

    public string|PostProductsIdBodyPackageDimensionsOption1 $package_dimensions;

    public bool $shippable;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public string $tax_code;

    public string|PostProductsIdBodyTaxDetailsOption1 $tax_details;

    public string $unit_label;

    public string $url;
}
