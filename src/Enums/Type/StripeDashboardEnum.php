<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * A value indicating the Stripe dashboard this account has access to independent of the Connect application.
 *
 * Used by:
 * - account_unification_account_controller_stripe_dashboard.Type
 * - V1.Accounts.Post.Controller.Stripe_dashboard.Type
 */
enum StripeDashboardEnum: string
{
    case Express = 'express';
    case Full = 'full';
    case None = 'none';
}
