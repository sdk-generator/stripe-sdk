<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Charges\Post\{RadarOptions, Shipping, TransferData};
use \StripeSDK\DTOs\V1\Charges\Post\Card\Option1;
use \StripeSDK\DTOs\V1\Charges\Post\Destination\Option1 as DestinationOption1;

final class Post extends DTO
{
    public int $amount;

    public int $application_fee;

    public int $application_fee_amount;

    public bool $capture;

    public string|Option1 $card;

    public string $currency;

    #[Length(max: 500)]
    public string $customer;

    #[Length(max: 40000)]
    public string $description;

    public string|DestinationOption1 $destination;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $on_behalf_of;

    public RadarOptions $radar_options;

    public string $receipt_email;

    public Shipping $shipping;

    #[Length(max: 5000)]
    public string $source;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public TransferData $transfer_data;

    public string $transfer_group;
}
