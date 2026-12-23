<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPlansBodyProductOption1 extends DTO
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

    public PostPlansBodyProductOption1TaxDetails $tax_details;

    #[Length(max: 12)]
    public string $unit_label;
}
