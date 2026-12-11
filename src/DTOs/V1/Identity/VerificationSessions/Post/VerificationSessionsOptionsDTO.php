<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\Post;

/**
 * session_options_param
 *
 * A set of options for the session’s verification checks.
 */
final class VerificationSessionsOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Identity\VerificationSessions\Post\Options\OptionsDocumentDTO|\SDKGenerator\Runtime\Clear $document;
}
