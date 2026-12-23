<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeCardPresent extends DTO
{
    public string $application_cryptogram;

    public string $application_preferred_name;

    public ?string $authorization_code;

    public string $authorization_response_code;

    public ?string $brand;

    public ?string $country;

    public string $cvm_type;

    public ?string $data_type;

    public string $dedicated_file_name;

    public string $emv_auth_data;

    public ?string $evidence_customer_signature;

    public ?string $evidence_transaction_certificate;

    public ?int $exp_month;

    public ?int $exp_year;

    public string $fingerprint;

    public ?string $funding;

    public ?string $last4;

    public ?string $pos_device_id;

    public string $pos_entry_mode;

    public ?string $read_method;

    public ?string $reader;

    public string $terminal_verification_results;

    public string $transaction_status_information;
}
