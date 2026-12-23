<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class ClimateRemovalsOrderDeliveries extends DTO
{
    #[Required]
    public int $delivered_at;

    public ?ClimateRemovalsLocation $location;

    #[Required, Length(max: 5000)]
    public string $metric_tons;

    #[Length(max: 5000), NullableField]
    public ?string $registry_url;

    #[Required]
    public ClimateSupplier $supplier;
}
