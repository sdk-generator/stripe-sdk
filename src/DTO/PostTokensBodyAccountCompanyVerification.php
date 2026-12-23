<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTokensBodyAccountCompanyVerification extends DTO
{
    public PostTokensBodyAccountCompanyVerificationDocument $document;
}
