<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * A value indicating responsibility for collecting requirements on this account. Only returned when the Connect application retrieving the resource controls the account.
 *
 * Used by:
 * - account_unification_account_controller.Requirement_collection
 * - account_unification_account_controller_losses.Payments
 * - V1.Accounts.Post.Controller.Losses.Payments
 * - V1.Accounts.Post.Controller.Requirement_collection
 */
enum RequirementCollectionEnum: string
{
    case Application = 'application';
    case Stripe = 'stripe';
}
