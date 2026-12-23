<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingTransactionPurchaseDetailsReceipt;

final class IssuingTransactionPurchaseDetails extends DTO
{
    public ?IssuingTransactionFleetData $fleet;

    public ?IssuingTransactionFlightData $flight;

    public ?IssuingTransactionFuelData $fuel;

    public ?IssuingTransactionLodgingData $lodging;

    public ?IssuingTransactionPurchaseDetailsReceipt $receipt;

    #[Length(max: 5000), NullableField]
    public ?string $reference;
}
