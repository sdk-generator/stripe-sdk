<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.Charges.ByCharge.Post.Fraud_details.User_report
 */
enum UserReportEnum: string
{
    case Empty_ = '';
    case Fraudulent = 'fraudulent';
    case Safe = 'safe';
}
