<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Identity.VerificationReports.Get.Query.Type
 * - V1.Identity.VerificationSessions.Post.Type
 * - V1.Identity.VerificationSessions.BySession.Post.Type
 */
enum VerificationReportsEnum: string
{
    case Document = 'document';
    case IdNumber = 'id_number';
}
