<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{GelatoSessionMatchingOptionsDob, GelatoSessionMatchingOptionsName};

final class GelatoSessionMatchingOptions extends DTO
{
    public GelatoSessionMatchingOptionsDob $dob;

    public GelatoSessionMatchingOptionsName $name;
}
