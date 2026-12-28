<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasuryOutboundPaymentsResourceOutboundPaymentResourceTrackingDetailsType: string
{
    case Ach = 'ach';
    case UsDomesticWire = 'us_domestic_wire';
}
