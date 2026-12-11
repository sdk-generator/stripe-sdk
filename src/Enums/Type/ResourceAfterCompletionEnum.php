<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The specified behavior after the purchase is complete.
 *
 * Used by:
 * - payment_links_resource_after_completion.Type
 * - V1.PaymentLinks.Post.After_completion.Type
 * - V1.PaymentLinks.ByPaymentLink.Post.After_completion.Type
 */
enum ResourceAfterCompletionEnum: string
{
    case HostedConfirmation = 'hosted_confirmation';
    case Redirect = 'redirect';
}
