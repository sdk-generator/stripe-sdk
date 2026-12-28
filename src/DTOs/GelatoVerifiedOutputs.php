<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{GelatoDocumentReportSex, GelatoIdNumberReportIdNumberType};

final class GelatoVerifiedOutputs extends DTO
{
    public ?Address $address;

    public ?GelatoDataVerifiedOutputsDate $dob;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 5000), NullableField]
    public ?string $first_name;

    #[Length(max: 5000), NullableField]
    public ?string $id_number;

    public ?GelatoIdNumberReportIdNumberType $id_number_type;

    #[Length(max: 5000), NullableField]
    public ?string $last_name;

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    public ?GelatoDocumentReportSex $sex;

    #[Length(max: 5000), NullableField]
    public ?string $unparsed_place_of_birth;

    #[Length(max: 5000), NullableField]
    public ?string $unparsed_sex;
}
