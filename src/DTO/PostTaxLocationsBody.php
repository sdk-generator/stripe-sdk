<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTaxLocationsBody extends DTO
{
    #[Required]
    public PostTaxLocationsBodyAddress $address;

    #[Length(max: 5000)]
    public string $description;

    public StringMap $expand;

    #[Wire('type')]
    public const string TYPE = 'performance';
}
