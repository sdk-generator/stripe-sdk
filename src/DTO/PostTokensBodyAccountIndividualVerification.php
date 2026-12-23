<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTokensBodyAccountIndividualVerification extends DTO
{
    public PostTokensBodyAccountIndividualVerificationAdditionalDocument $additional_document;

    public PostTokensBodyAccountIndividualVerificationDocument $document;
}
