<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Dob, Name};

final class GelatoSessionMatchingOptions extends DTO
{
    public Dob $dob;

    public Name $name;
}
