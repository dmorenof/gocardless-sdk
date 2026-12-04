<?php

declare(strict_types=1);

namespace GoCardlessSDK\Customers\ByCustomerId;

final class DateOfBirth extends \GoCardlessSDK\GoCardlessAPISDK
{
    /** POST /customers/{customer_id}/date_of_birth [operationId: date_of_birth_customer] */
    /**
     * Submit date of birth
     *
     * Submits the date of birth of a customer, in response to a `request_for_information_required`
     * event. Only available to organisations enabled for this by GoCardless, and only with an API key.
     * Returns the customer. Submitting again when a date of birth is already held for the
     * customer also returns 200 and changes nothing, so the event can be handled idempotently.
     *
     * This fails with:
     *
     * - `date_of_birth_not_requested` if no date of birth has been requested for the customer, or
     * the organisation is not enabled.
     *
     * - `date_of_birth_request_closed` if the request has finished (answered, expired or cancelled).
     *
     * - `validation_failed` if the date is in the future or before 1900-01-01.
     *
     * - an `invalid_api_usage` error (422) on `date_of_birth` if the date is not a valid ISO 8601
     * calendar date (YYYY-MM-DD).
     *
     * - an `invalid_api_usage` error (400, invalid document structure) if the request contains any
     * field other than `date_of_birth`.
     */
    public static function post(string $customer_id, \GoCardlessSDK\PostParams\Customers\ByCustomerId\DateOfBirth $params): \GoCardlessSDK\DTOs\Customer\SingleResource\Response
    {
        return self::client()->resource(\GoCardlessSDK\Resources\Customers\ByCustomerId\DateOfBirth::class)->post($customer_id, $params);
    }
}
