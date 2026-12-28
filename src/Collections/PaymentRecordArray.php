<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentRecord;
use \TypedArray\TypedCollection;

final class PaymentRecordArray extends TypedCollection
{
    protected PaymentRecord $type;
}
