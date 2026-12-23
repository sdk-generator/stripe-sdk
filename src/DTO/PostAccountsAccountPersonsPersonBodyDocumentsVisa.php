<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountPersonsPersonBodyDocumentsVisaFiles;

final class PostAccountsAccountPersonsPersonBodyDocumentsVisa extends DTO
{
    public PostAccountsAccountPersonsPersonBodyDocumentsVisaFiles $files;
}
