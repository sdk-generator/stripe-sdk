<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AddressLine1Check, AddressPostalCodeCheck, CvcCheck};

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceChecks extends DTO
{
    public ?AddressLine1Check $address_line1_check;

    public ?AddressPostalCodeCheck $address_postal_code_check;

    public ?CvcCheck $cvc_check;
}
