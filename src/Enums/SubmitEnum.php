<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Set to `always` to skip the fingerprinting step and submit this Authentication immediately or `if_fingerprinting_not_supported` to submit this Authentication only if fingerprinting is not available. This parameter defaults to `never`.
 *
 * Refer to the [Submit at creation section of the standalone 3DS guide](/payments/3d-secure/standalone-3d-secure#submit-at-creation) for more information.
 *
 * Used by:
 * - V1.ThreeDSecure.Authentications.Post.Submit
 */
enum SubmitEnum: string
{
    case Always = 'always';
    case IfFingerprintingNotSupported = 'if_fingerprinting_not_supported';
    case Never_ = 'never';
}
