<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AddressLine1Check;

/**
 * Whether the cardholder provided an address first line and if it matched the cardholder’s `billing.address.line1`.
 *
 * Used by:
 * - issuing_authorization_verification_data.Address_line1_check
 * - issuing_authorization_verification_data.Address_postal_code_check
 * - issuing_authorization_verification_data.Cvc_check
 * - issuing_authorization_verification_data.Expiry_check
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Address_line1_check
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Address_postal_code_check
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Cvc_check
 * - V1.TestHelpers.Issuing.Authorizations.Post.Verification_data.Expiry_check
 */
enum VerificationDataEnum: string
{
    case Match_ = 'match';
    case Mismatch = 'mismatch';
    case NotProvided = 'not_provided';
}
