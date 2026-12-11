<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Configure whether a Checkout Session creates a Customer when the Checkout Session completes.
 *
 * Used by:
 * - checkout.session.Customer_creation
 * - checkout.session.Payment_method_collection
 * - payment_link.Customer_creation
 * - payment_link.Payment_method_collection
 * - V1.Checkout.Sessions.Post.Customer_creation
 * - V1.Checkout.Sessions.Post.Payment_method_collection
 * - V1.PaymentLinks.Post.Customer_creation
 * - V1.PaymentLinks.Post.Payment_method_collection
 * - V1.PaymentLinks.ByPaymentLink.Post.Customer_creation
 * - V1.PaymentLinks.ByPaymentLink.Post.Payment_method_collection
 */
enum CustomerCreationEnum: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
}
