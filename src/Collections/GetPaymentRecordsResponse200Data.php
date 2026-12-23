<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\PaymentRecord;
use \TypedArray\TypedCollection;

final class GetPaymentRecordsResponse200Data extends TypedCollection
{
    protected PaymentRecord $type;
}
