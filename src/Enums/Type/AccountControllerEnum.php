<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The controller type. Can be `application`, if a Connect application controls the account, or `account`, if the account controls itself.
 *
 * Used by:
 * - account_unification_account_controller.Type
 * - V1.Accounts.Post.Controller.Fees.Payer
 */
enum AccountControllerEnum: string
{
    case Account = 'account';
    case Application = 'application';
}
