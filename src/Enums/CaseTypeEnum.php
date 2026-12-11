<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of dispute opened. Different case types may have varying fees and financial impact.
 *
 * Used by:
 * - dispute_payment_method_details_card.Case_type
 */
enum CaseTypeEnum: string
{
    case Block = 'block';
    case Chargeback = 'chargeback';
    case Compliance = 'compliance';
    case Inquiry = 'inquiry';
    case Resolution = 'resolution';
}
