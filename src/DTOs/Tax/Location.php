<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Tax;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\Address;

final class Location extends DTO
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
