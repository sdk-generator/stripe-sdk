<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\Dispute;
use \TypedArray\TypedCollection;

final class DisputeArray extends TypedCollection
{
    protected Dispute $type;
}
