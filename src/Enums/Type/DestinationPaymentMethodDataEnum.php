<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Treasury.OutboundTransfers.Post.Destination_payment_method_data.Type
 */
enum DestinationPaymentMethodDataEnum: string
{
    case FinancialAccount = 'financial_account';
}
