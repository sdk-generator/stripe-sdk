<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Identity\VerificationReports\Get;

enum QueryType: string
{
    case Document = 'document';
    case IdNumber = 'id_number';
}
