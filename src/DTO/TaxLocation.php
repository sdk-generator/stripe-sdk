<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class TaxLocation extends DTO
{
    #[Required]
    public Address $address;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'tax.location';

    #[Wire('type')]
    public const string TYPE = 'performance';
}
