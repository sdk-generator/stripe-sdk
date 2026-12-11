<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates whether this 3DS Authentication is being performed for a payment or non-payment use case.
 *
 * Used by:
 * - three_d_secure.authentication.Message_category
 * - V1.ThreeDSecure.Authentications.Post.Message_category
 */
enum MessageCategoryEnum: string
{
    case NonPaymentAuthentication = 'non_payment_authentication';
    case PaymentAuthentication = 'payment_authentication';
}
