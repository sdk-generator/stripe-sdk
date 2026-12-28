<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Receipt;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\{
    Fleet, Flight, Fuel, Lodging
};

final class PurchaseDetails extends DTO
{
    public Fleet $fleet;

    public Flight $flight;

    public Fuel $fuel;

    public Lodging $lodging;

    public Receipt $receipt;

    #[Length(max: 5000)]
    public string $reference;
}
