<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Entitlements;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class Feature extends DTO
{
    #[Required]
    public bool $active;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required, Length(max: 5000)]
    public string $lookup_key;

    #[Required]
    public StringMap $metadata;

    #[Required, Length(max: 80)]
    public string $name;

    #[Wire('object')]
    public const string OBJECT = 'entitlements.feature';
}
