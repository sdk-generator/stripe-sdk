<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Tax;

use \StripeSDK\DTOs\Tax\Registration;
use \TypedArray\TypedCollection;

final class RegistrationArray extends TypedCollection
{
    protected Registration $type;
}
