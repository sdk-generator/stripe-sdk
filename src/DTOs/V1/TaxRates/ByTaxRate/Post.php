<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TaxRates\ByTaxRate;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\TaxRates\ByTaxRate\PostTaxType;

final class Post extends DTO
{
    public bool $active;

    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 5000)]
    public string $description;

    #[Length(max: 50)]
    public string $display_name;

    public StringMap $expand;

    #[Length(max: 50)]
    public string $jurisdiction;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $state;

    public PostTaxType $tax_type;
}
