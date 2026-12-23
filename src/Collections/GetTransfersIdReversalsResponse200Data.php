<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TransferReversal;
use \TypedArray\TypedCollection;

final class GetTransfersIdReversalsResponse200Data extends TypedCollection
{
    protected TransferReversal $type;
}
