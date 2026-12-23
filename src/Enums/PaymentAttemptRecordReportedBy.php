<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentAttemptRecordReportedBy: string
{
    case SelfModel = 'self';
    case Stripe = 'stripe';
}
