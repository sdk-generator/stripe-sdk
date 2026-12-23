<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPersonsBodyVerification extends DTO
{
    public PostAccountsAccountPersonsBodyVerificationAdditionalDocument $additional_document;

    public PostAccountsAccountPersonsBodyVerificationDocument $document;
}
