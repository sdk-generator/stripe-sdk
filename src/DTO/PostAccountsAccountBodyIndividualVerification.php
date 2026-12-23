<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodyIndividualVerification extends DTO
{
    public PostAccountsAccountBodyIndividualVerificationAdditionalDocument $additional_document;

    public PostAccountsAccountBodyIndividualVerificationDocument $document;
}
