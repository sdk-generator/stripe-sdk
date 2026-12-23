<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Identity\VerificationSessions\BySession;

enum PostType: string
{
    case Document = 'document';
    case IdNumber = 'id_number';
}
