<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum GelatoIdNumberReportErrorCode: string
{
    case IdNumberInsufficientDocumentData = 'id_number_insufficient_document_data';
    case IdNumberMismatch = 'id_number_mismatch';
    case IdNumberUnverifiedOther = 'id_number_unverified_other';
}
