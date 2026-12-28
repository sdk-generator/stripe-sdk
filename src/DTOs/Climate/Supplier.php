<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Climate;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ClimateRemovalsLocationArray;
use \StripeSDK\Enums\Climate\SupplierRemovalPathway;

final class Supplier extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $info_url;

    #[Required]
    public bool $livemode;

    #[Required]
    public ClimateRemovalsLocationArray $locations;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'climate.supplier';

    #[Required]
    public SupplierRemovalPathway $removal_pathway;
}
