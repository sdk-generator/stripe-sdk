<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Reason14: string
{
    case CardholderAuthentication = 'cardholder_authentication';
    case IssuerRequested = 'issuer_requested';
    case LiabilityShift = 'liability_shift';
    case ProcessingCosts = 'processing_costs';
    case RegulatoryCompliance = 'regulatory_compliance';
}
