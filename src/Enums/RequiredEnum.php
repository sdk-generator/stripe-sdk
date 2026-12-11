<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - payment_links_resource_tax_id_collection.Required
 * - payment_pages_checkout_session_tax_id_collection.Required
 * - V1.Checkout.Sessions.Post.Tax_id_collection.Required
 * - V1.PaymentLinks.Post.Tax_id_collection.Required
 * - V1.PaymentLinks.ByPaymentLink.Post.Tax_id_collection.Required
 */
enum RequiredEnum: string
{
    case IfSupported = 'if_supported';
    case Never_ = 'never';
}
