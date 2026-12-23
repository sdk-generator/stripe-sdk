<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentMethodDetailsPaymentRecordKonbini extends DTO
{
    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodKonbiniDetailsResourceStore $store;
}
