<?php
declare(strict_types=1);

namespace SdkTests;

use GoCardlessSDK\Configuration;
use GoCardlessSDK\Customers\ByCustomerId\DateOfBirth;
use GoCardlessSDK\GoCardlessAPISDK;
use GoCardlessSDK\PostParams\Customers\ByCustomerId\DateOfBirth as DateOfBirthParams;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SDKGenerator\Runtime\ApiException;
use SDKGenerator\Runtime\Security\SecurityCredentials;
use SDKGenerator\Runtime\Transport\HttpResponse;
use SDKGenerator\Runtime\Transport\TransportInterface;

final class DateOfBirthContractTest extends TestCase
{
    /** @return iterable<string, array{int}> */
    public static function successStatuses(): iterable
    {
        yield 'created' => [201];
        yield 'idempotent resubmission' => [200];
    }

    #[DataProvider('successStatuses')]
    public function testDecodesCustomerOnEachDocumentedSuccess(int $status): void
    {
        $params = $this->configureOffline($status);
        self::assertSame('CU_TEST', DateOfBirth::post('CU_TEST', $params)->customers->id);
    }

    public function testDoesNotAcceptAnUndocumentedSuccessCode(): void
    {
        $params = $this->configureOffline(202);
        $this->expectException(ApiException::class);
        $this->expectExceptionCode(202);
        DateOfBirth::post('CU_TEST', $params);
    }

    private function configureOffline(int $status): DateOfBirthParams
    {
        $configuration = new Configuration();
        $configuration->baseUrl = 'https://gocardless-sdk.invalid';
        $configuration->securityCredentials = new SecurityCredentials(['bearerAuth' => 'dummy-test-only']);
        $configuration->transport = new class ($status) implements TransportInterface {
            public function __construct(private readonly int $status) {}

            public function send(string $method, string $url, array $headers, ?string $body): HttpResponse
            {
                TestCase::assertSame('POST', $method);
                TestCase::assertSame('https://gocardless-sdk.invalid/customers/CU_TEST/date_of_birth', $url);
                TestCase::assertSame('2015-07-06', $headers['GoCardless-Version'] ?? null);
                TestCase::assertSame(
                    ['customers' => ['date_of_birth' => '1990-01-01']],
                    json_decode($body ?? '', true, 512, JSON_THROW_ON_ERROR),
                );

                return new HttpResponse(
                    $this->status,
                    '{"customers":{"id":"CU_TEST"}}',
                    ['Content-Type' => 'application/json'],
                );
            }
        };
        GoCardlessAPISDK::configure($configuration);

        return new DateOfBirthParams((object) [
            'GoCardless-Version' => '2015-07-06',
            'body' => (object) ['customers' => (object) ['date_of_birth' => '1990-01-01']],
        ]);
    }
}
