<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class PaymentsPrimitivesPaymentRecordsResourceProcessorDetails extends DTO
{
    public PaymentsPrimitivesPaymentRecordsResourceProcessorDetailsResourceCustomDetails $custom;

    #[Wire('type')]
    public const string TYPE = 'custom';
}
