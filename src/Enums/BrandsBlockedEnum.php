<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - payment_links_resource_card_restrictions.Brands_blockedItem
 * - payment_pages_private_card_payment_method_options_resource_restrictions.Brands_blockedItem
 * - V1.Checkout.Sessions.Post.Payment_method_options.Card.Restrictions.Brands_blockedItem
 * - V1.PaymentLinks.Post.Payment_method_options.Card.Restrictions.Brands_blockedItem
 * - V1.PaymentLinks.ByPaymentLink.Post.Payment_method_options.Card.Restrictions.Brands_blockedItem
 */
enum BrandsBlockedEnum: string
{
    case AmericanExpress = 'american_express';
    case DiscoverGlobalNetwork = 'discover_global_network';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
