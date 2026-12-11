<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The 3DS directory server with which this 3DS Authentication was processed.
 *
 * Used by:
 * - three_d_secure.authentication.Directory_server
 * - V1.ThreeDSecure.Authentications.Post.Directory_server
 */
enum DirectoryServerEnum: string
{
    case AmericanExpress = 'american_express';
    case CartesBancaires = 'cartes_bancaires';
    case Discover = 'discover';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
