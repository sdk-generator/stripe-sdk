<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Identity;

use \StripeSDK\DTOs\Identity\VerificationSession;
use \TypedArray\TypedCollection;

final class VerificationSessionArray extends TypedCollection
{
    protected VerificationSession $type;
}
