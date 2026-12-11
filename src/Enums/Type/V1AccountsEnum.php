<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The `type` parameter is deprecated. Use [`controller`](/api/accounts/create#create_account-controller) instead to configure dashboard access, fee payer, loss liability, and requirement collection.
 *
 * Used by:
 * - V1.Accounts.Post.Type
 */
enum V1AccountsEnum: string
{
    case Custom = 'custom';
    case Express = 'express';
    case Standard = 'standard';
}
