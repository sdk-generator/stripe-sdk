<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Status27, Type39};

final class IssuingPhysicalBundle extends DTO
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
    public Status27 $status;

    #[Required]
    public Type39 $type;
}
