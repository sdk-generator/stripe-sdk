<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersBodyIndividualVerification extends DTO
{
    public PostIssuingCardholdersBodyIndividualVerificationDocument $document;
}
