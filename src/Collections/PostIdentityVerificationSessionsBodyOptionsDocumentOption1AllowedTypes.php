<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\Identity\VerificationSessions\Post\Options\Document\Option1AllowedTypes;
use \TypedArray\TypedCollection;

final class PostIdentityVerificationSessionsBodyOptionsDocumentOption1AllowedTypes extends TypedCollection
{
    protected Option1AllowedTypes $type;
}
