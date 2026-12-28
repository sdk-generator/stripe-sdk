<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{ProductMarketingFeatureArray, StringMap, Strings};

final class Product extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public int $created;

    public string|Price|null $default_price;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public Strings $images;

    #[Required]
    public bool $livemode;

    #[Required]
    public ProductMarketingFeatureArray $marketing_features;

    #[Required]
    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'product';

    public ?PackageDimensions $package_dimensions;

    public ?bool $shippable;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    public string|TaxCode|null $tax_code;

    public ?TaxProductTaxDetailsResourceTaxDetails $tax_details;

    #[Length(max: 5000), NullableField]
    public ?string $unit_label;

    #[Required]
    public int $updated;

    #[Length(max: 2048), NullableField]
    public ?string $url;
}
