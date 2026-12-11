<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The business type.
 *
 * Used by:
 * - account.Business_type
 * - V1.Accounts.Post.Business_type
 * - V1.Accounts.ByAccount.Post.Business_type
 * - V1.Tokens.Post.Account.Business_type
 */
enum BusinessTypeEnum: string
{
    case Company = 'company';
    case GovernmentEntity = 'government_entity';
    case Individual = 'individual';
    case NonProfit = 'non_profit';
}
