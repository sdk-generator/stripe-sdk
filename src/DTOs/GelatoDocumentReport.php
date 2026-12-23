<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\Enums\{Sex, Status18, Type29};

final class GelatoDocumentReport extends DTO
{
    public ?Address $address;

    public ?GelatoDataDocumentReportDateOfBirth $dob;

    public ?GelatoDocumentReportError $error;

    public ?GelatoDataDocumentReportExpirationDate $expiration_date;

    public ?Strings $files;

    #[Length(max: 5000), NullableField]
    public ?string $first_name;

    public ?GelatoDataDocumentReportIssuedDate $issued_date;

    #[Length(max: 5000), NullableField]
    public ?string $issuing_country;

    #[Length(max: 5000), NullableField]
    public ?string $last_name;

    #[Length(max: 5000), NullableField]
    public ?string $number;

    public ?Sex $sex;

    #[Required]
    public Status18 $status;

    public ?Type29 $type;

    #[Length(max: 5000), NullableField]
    public ?string $unparsed_place_of_birth;

    #[Length(max: 5000), NullableField]
    public ?string $unparsed_sex;
}
