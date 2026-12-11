<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post;

/**
 * session_options_param
 *
 * A set of options for the session’s verification checks.
 */
final class BySessionOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\Options\OptionsDocumentDTO|\SDKGenerator\Runtime\Clear $document;
}
