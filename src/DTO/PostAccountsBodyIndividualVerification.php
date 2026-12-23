<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsBodyIndividualVerification extends DTO
{
    public PostAccountsBodyIndividualVerificationAdditionalDocument $additional_document;

    public PostAccountsBodyIndividualVerificationDocument $document;
}
