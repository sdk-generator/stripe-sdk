<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AddressLine1Check;

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceChecks extends DTO
{
    public ?AddressLine1Check $address_line1_check;

    public ?AddressLine1Check $address_postal_code_check;

    public ?AddressLine1Check $cvc_check;
}
