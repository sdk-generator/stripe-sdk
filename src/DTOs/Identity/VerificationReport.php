<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Identity;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\{
    GelatoDocumentReport, GelatoEmailReport, GelatoIdNumberReport, GelatoPhoneReport, GelatoSelfieReport,
    GelatoVerificationReportOptions
};
use \StripeSDK\Enums\Identity\VerificationReportType;

final class VerificationReport extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $client_reference_id;

    #[Required]
    public int $created;

    public GelatoDocumentReport $document;

    public GelatoEmailReport $email;

    #[Required, Length(max: 5000)]
    public string $id;

    public GelatoIdNumberReport $id_number;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'identity.verification_report';

    public GelatoVerificationReportOptions $options;

    public GelatoPhoneReport $phone;

    public GelatoSelfieReport $selfie;

    #[Required]
    public VerificationReportType $type;

    #[Length(max: 5000)]
    public string $verification_flow;

    #[Length(max: 5000), NullableField]
    public ?string $verification_session;
}
