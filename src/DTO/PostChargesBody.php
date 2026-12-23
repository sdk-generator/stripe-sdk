<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostChargesBody extends DTO
{
    public int $amount;

    public int $application_fee;

    public int $application_fee_amount;

    public bool $capture;

    public string|PostChargesBodyCardOption1 $card;

    public string $currency;

    #[Length(max: 500)]
    public string $customer;

    #[Length(max: 40000)]
    public string $description;

    public string|PostChargesBodyDestinationOption1 $destination;

    public StringMap $expand;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $on_behalf_of;

    public PostChargesBodyRadarOptions $radar_options;

    public string $receipt_email;

    public PostChargesBodyShipping $shipping;

    #[Length(max: 5000)]
    public string $source;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public PostChargesBodyTransferData $transfer_data;

    public string $transfer_group;
}
