<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountsAccountPersonsPersonBodyVerification extends DTO
{
    public PostAccountsAccountPersonsPersonBodyVerificationAdditionalDocument $additional_document;

    public PostAccountsAccountPersonsPersonBodyVerificationDocument $document;
}
