<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTokensBodyPersonVerification extends DTO
{
    public PostTokensBodyPersonVerificationAdditionalDocument $additional_document;

    public PostTokensBodyPersonVerificationDocument $document;
}
