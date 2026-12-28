<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Plans\Post\Product;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Plans\Post\Product\Option1\TaxDetails;

final class Option1 extends DTO
{
    public bool $active;

    #[Length(max: 5000)]
    public string $id;

    public StringMap $metadata;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 5000)]
    public string $tax_code;

    public TaxDetails $tax_details;

    #[Length(max: 12)]
    public string $unit_label;
}
