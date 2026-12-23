<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Issuing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\IssuingPhysicalBundleFeatures;
use \StripeSDK\Enums\Issuing\{PhysicalBundleStatus, PhysicalBundleType};

final class PhysicalBundle extends DTO
{
    #[Required]
    public IssuingPhysicalBundleFeatures $features;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'issuing.physical_bundle';

    #[Required]
    public PhysicalBundleStatus $status;

    #[Required]
    public PhysicalBundleType $type;
}
