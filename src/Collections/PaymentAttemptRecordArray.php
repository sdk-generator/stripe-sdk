<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentAttemptRecord;
use \TypedArray\TypedCollection;

final class PaymentAttemptRecordArray extends TypedCollection
{
    protected PaymentAttemptRecord $type;
}
