<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TerminalReaderReaderResourceRefundPaymentActionReason: string
{
    case Duplicate = 'duplicate';
    case Fraudulent = 'fraudulent';
    case RequestedByCustomer = 'requested_by_customer';
}
