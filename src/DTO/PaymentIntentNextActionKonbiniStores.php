<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PaymentIntentNextActionKonbiniStores extends DTO
{
    public ?PaymentIntentNextActionKonbiniFamilymart $familymart;

    public ?PaymentIntentNextActionKonbiniLawson $lawson;

    public ?PaymentIntentNextActionKonbiniMinistop $ministop;

    public ?PaymentIntentNextActionKonbiniSeicomart $seicomart;
}
