<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TransferReversal;
use \TypedArray\TypedCollection;

final class TransferReversalsData extends TypedCollection
{
    protected TransferReversal $type;
}
