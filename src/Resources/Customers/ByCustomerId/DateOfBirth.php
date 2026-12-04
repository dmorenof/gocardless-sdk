<?php

declare(strict_types=1);

namespace GoCardlessSDK\Resources\Customers\ByCustomerId;

final class DateOfBirth extends \GoCardlessSDK\Client
{
    private const array POST = [
        'method' => 'POST',
        'path' => '/customers/{customer_id}/date_of_birth',
        'security' => [
            [
                'bearerAuth' => [],
            ],
        ],
        'success' => [
            200,
            201,
        ],
        'errors' => [
            400 => '\\GoCardlessSDK\\Responses\\Errors\\Status400Response',
            401 => '\\GoCardlessSDK\\Responses\\Errors\\Status401Response',
            404 => '\\GoCardlessSDK\\Responses\\Errors\\Status404Response',
            422 => '\\GoCardlessSDK\\Responses\\Errors\\Status422Response',
            500 => '\\GoCardlessSDK\\Responses\\Errors\\Status500Response',
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status400Response',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status401Response',
                'schemaNullable' => false,
            ],
            404 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status404Response',
                'schemaNullable' => false,
            ],
            422 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status422Response',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\GoCardlessSDK\\Responses\\Errors\\Status500Response',
                'schemaNullable' => false,
            ],
        ],
        'responseTypes' => [
            200 => [
                'type' => '\\GoCardlessSDK\\DTOs\\Customer\\SingleResource\\Response',
                'schemaNullable' => false,
            ],
            201 => [
                'type' => '\\GoCardlessSDK\\DTOs\\Customer\\SingleResource\\Response',
                'schemaNullable' => false,
            ],
        ],
        'requestBody' => [
            'type' => '\\GoCardlessSDK\\Requests\\Customers\\ByCustomerId\\DateOfBirth\\Post',
            'nullable' => false,
            'required' => false,
            'rules' => [],
        ],
    ];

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
    public function post(string $customer_id, \GoCardlessSDK\PostParams\Customers\ByCustomerId\DateOfBirth $params): \GoCardlessSDK\DTOs\Customer\SingleResource\Response
    {
        /** @var \GoCardlessSDK\DTOs\Customer\SingleResource\Response $result */
        $result = $this->executeArguments(self::operation(self::POST), path: ['customer_id' => $customer_id], parameters: $params);
        return $result;
    }
}
