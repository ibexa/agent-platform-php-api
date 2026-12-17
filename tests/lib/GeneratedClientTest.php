<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\Tests\AgentPlatform;

use GuzzleHttp\Psr7\Utils;
use Ibexa\AgentPlatform\ApiException;
use Ibexa\AgentPlatform\Client\AgentsApi;
use Ibexa\AgentPlatform\Configuration;
use Ibexa\AgentPlatform\Model\AdminModelPricingResponseSchema;
use Ibexa\AgentPlatform\Model\AdminModelProfileResponseSchema;
use Ibexa\AgentPlatform\Model\AgentListItemResponseSchema;
use Ibexa\AgentPlatform\Model\AgentListResponseSchema;
use Ibexa\AgentPlatform\Model\ConversationFeedbackPayloadSchema;
use Ibexa\AgentPlatform\Model\CreateAgentPayloadSchema;
use Ibexa\AgentPlatform\Model\ExecutionResponseSchema;
use Ibexa\AgentPlatform\Model\ExecutionStatus;
use Ibexa\AgentPlatform\Model\ExecutionTraceStepResponseSchema;
use Ibexa\AgentPlatform\Model\ModelInterface;
use Ibexa\AgentPlatform\Model\ModelReference;
use Ibexa\AgentPlatform\Model\ModelShortlistResponseSchema;
use Ibexa\AgentPlatform\Model\UpdateAgentPayloadSchema;
use Ibexa\AgentPlatform\ObjectSerializer;
use Ibexa\AgentPlatform\ResponseStatus;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class GeneratedClientTest extends TestCase
{
    public function testGeneratedModelClassesLoad(): void
    {
        $files = glob(__DIR__ . '/../../src/lib/Model/*.php');
        self::assertIsArray($files);
        foreach ($files as $file) {
            $class = 'Ibexa\\AgentPlatform\\Model\\' . basename($file, '.php');
            self::assertTrue(class_exists($class) || interface_exists($class), $class);
        }
    }

    public function testScalarAccessorsAndModelMetadata(): void
    {
        $agent = new AgentListItemResponseSchema();

        self::assertNull($agent->getName());
        self::assertSame($agent, $agent->setName('Assistant'));
        self::assertSame('Assistant', $agent->getName());
        self::assertSame('AgentListItemResponseSchema', $agent->getOpenAPIModelName());
        self::assertInstanceOf(ModelInterface::class, $agent);

        $reference = new ModelReference(['model_name' => 'example']);
        self::assertSame('example', $reference->getModelName());
        self::assertSame('ModelReference', $reference->getOpenAPIModelName());
    }

    public function testNumericEnumValues(): void
    {
        $feedback = new ConversationFeedbackPayloadSchema();

        self::assertSame([-1, 1], $feedback->getFeedbackRateAllowableValues());
        self::assertSame($feedback, $feedback->setFeedbackRate(-1));
        self::assertSame(-1, $feedback->getFeedbackRate());
    }

    public function testResponseStatusRangeBoundaries(): void
    {
        self::assertTrue(ResponseStatus::withinRange('2XX', 200));
        self::assertTrue(ResponseStatus::withinRange('2XX', 299));
        self::assertFalse(ResponseStatus::withinRange('2XX', 199));
        self::assertFalse(ResponseStatus::withinRange('2XX', 300));
    }

    public function testRequiredPathParameterIsStillValidated(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Missing the required parameter $agent_id');

        $method = new \ReflectionMethod(AgentsApi::class, 'deleteAgentRequest');
        $method->invoke(new AgentsApi(), null);
    }

    /**
     * @dataProvider contentDispositionProvider
     *
     * @param array<string, string[]> $headers
     */
    public function testFileDeserializationReadsResponseHeaders(array $headers): void
    {
        $directory = sys_get_temp_dir() . '/agent-platform-' . bin2hex(random_bytes(8));
        self::assertTrue(mkdir($directory));
        $previousConfig = Configuration::getDefaultConfiguration();
        Configuration::setDefaultConfiguration((new Configuration())->setTempFolderPath($directory));
        $path = $directory . '/report.txt';

        try {
            $file = ObjectSerializer::deserialize(Utils::streamFor('file contents'), '\SplFileObject', $headers);
            self::assertInstanceOf(\SplFileObject::class, $file);
            self::assertSame($path, $file->getPathname());
            self::assertSame('file contents', $file->fread(13));
            unset($file);
        } finally {
            Configuration::setDefaultConfiguration($previousConfig);
            if (is_file($path)) {
                unlink($path);
            }
            rmdir($directory);
        }
    }

    /** @return iterable<string, array{array<string, string[]>}> */
    public static function contentDispositionProvider(): iterable
    {
        yield 'canonical' => [['Content-Disposition' => ['inline; filename="report.txt"']]];
        yield 'lowercase' => [['content-disposition' => ['inline; filename="../../report.txt"']]];
    }

    public function testGeneratedAccessorTypesMatchSerializerTypes(): void
    {
        $files = glob(__DIR__ . '/../../src/lib/Model/*.php');
        self::assertIsArray($files);
        foreach ($files as $file) {
            $class = 'Ibexa\\AgentPlatform\\Model\\' . basename($file, '.php');
            if (!class_exists($class) || !is_subclass_of($class, ModelInterface::class)) {
                continue;
            }

            foreach ($class::openAPITypes() as $property => $schemaType) {
                $getter = new \ReflectionMethod($class, $class::getters()[$property]);
                $nativeType = $getter->getReturnType();
                if ($nativeType === null) {
                    continue;
                }

                $expectedType = match (true) {
                    str_ends_with($schemaType, '[]'),
                    str_starts_with($schemaType, 'array<') => 'array',
                    $schemaType === 'integer' => 'int',
                    default => $schemaType,
                };
                self::assertInstanceOf(\ReflectionNamedType::class, $nativeType);
                self::assertSame($expectedType, $nativeType->getName(), $class . '::' . $property);
                self::assertTrue($nativeType->allowsNull(), $class . '::' . $property);

                $setter = new \ReflectionMethod($class, $class::setters()[$property]);
                $parameterType = $setter->getParameters()[0]->getType();
                self::assertInstanceOf(\ReflectionNamedType::class, $parameterType);
                self::assertSame($expectedType, $parameterType->getName(), $class . '::' . $property);
            }
        }
    }

    public function testNullableFieldSerialization(): void
    {
        $payload = new UpdateAgentPayloadSchema();
        $defaults = (array) ObjectSerializer::sanitizeForSerialization($payload);

        self::assertArrayNotHasKey('description', $defaults);

        $payload->setDescription(null);
        self::assertEquals($defaults + ['description' => null], (array) ObjectSerializer::sanitizeForSerialization($payload));

        $payload->setDescription('Updated');
        self::assertEquals($defaults + ['description' => 'Updated'], (array) ObjectSerializer::sanitizeForSerialization($payload));
    }

    public function testNonJsonRequestBodyPreservesStringableModels(): void
    {
        $payload = (new CreateAgentPayloadSchema())->setName('Assistant');
        $request = (new AgentsApi())->createAgentRequest($payload, 'application/xml');

        self::assertSame((string) $payload, (string) $request->getBody());
        self::assertSame('application/xml', $request->getHeaderLine('Content-Type'));
    }

    /**
     * @dataProvider modelStringSerializationProvider
     */
    public function testModelStringSerializationReportsInvalidJson(string $method): void
    {
        $payload = (new CreateAgentPayloadSchema())->setName("\xB1");
        $this->expectException(\JsonException::class);
        $payload->$method();
    }

    /** @return iterable<array{string}> */
    public static function modelStringSerializationProvider(): iterable
    {
        yield ['__toString'];
        yield ['toHeaderValue'];
    }

    public function testFileDeserializationReportsOpenFailure(): void
    {
        $directory = sys_get_temp_dir() . '/agent-platform-' . bin2hex(random_bytes(8));
        self::assertTrue(mkdir($directory));
        $previousConfig = Configuration::getDefaultConfiguration();
        Configuration::setDefaultConfiguration((new Configuration())->setTempFolderPath(sys_get_temp_dir()));

        try {
            $this->expectException(\RuntimeException::class);
            ObjectSerializer::deserialize('data', '\SplFileObject', [
                'Content-Disposition' => ['inline; filename="' . basename($directory) . '"'],
            ]);
        } finally {
            Configuration::setDefaultConfiguration($previousConfig);
            rmdir($directory);
        }
    }

    public function testEnumAndNestedModelDeserialization(): void
    {
        $execution = ObjectSerializer::deserialize(
            (object) ['status' => ExecutionStatus::SUCCESS],
            ExecutionResponseSchema::class
        );
        self::assertInstanceOf(ExecutionResponseSchema::class, $execution);
        self::assertSame(ExecutionStatus::SUCCESS, $execution->getStatus());

        $list = ObjectSerializer::deserialize(
            (object) ['agents' => [(object) ['id' => 42, 'name' => 'Assistant']], 'total_count' => 1],
            AgentListResponseSchema::class
        );
        self::assertInstanceOf(AgentListResponseSchema::class, $list);
        $agents = $list->getAgents();
        self::assertIsArray($agents);
        self::assertCount(1, $agents);
        self::assertArrayHasKey(0, $agents);
        self::assertInstanceOf(AgentListItemResponseSchema::class, $agents[0]);
        self::assertSame(42, $agents[0]->getId());
        self::assertSame(1, $list->getTotalCount());
    }

    public function testExecutionResultAcceptsStringsObjectsAndNull(): void
    {
        foreach (['answer', (object) ['answer' => 42], null] as $result) {
            $execution = ObjectSerializer::deserialize(
                (object) ['result' => $result],
                ExecutionResponseSchema::class,
            );
            self::assertInstanceOf(ExecutionResponseSchema::class, $execution);
            self::assertEquals($result, $execution->getResult());
        }
    }

    public function testExecutionTraceStepInputAcceptsObjectsAndNull(): void
    {
        foreach ([(object) ['args' => (object) ['q' => 'x']], null] as $input) {
            $step = ObjectSerializer::deserialize(
                (object) ['input' => $input],
                ExecutionTraceStepResponseSchema::class,
            );
            self::assertInstanceOf(ExecutionTraceStepResponseSchema::class, $step);
            self::assertEquals($input, $step->getInput());
        }
    }

    public function testPublicModelProfileIncludesPricing(): void
    {
        $result = ObjectSerializer::deserialize(
            (object) ['data' => [(object) [
                'id' => 1,
                'current_pricing' => (object) ['currency' => 'USD'],
            ]], 'count' => 1],
            ModelShortlistResponseSchema::class,
        );
        self::assertInstanceOf(ModelShortlistResponseSchema::class, $result);
        $profiles = $result->getData();
        self::assertIsArray($profiles);
        self::assertCount(1, $profiles);
        self::assertArrayHasKey(0, $profiles);
        $profile = $profiles[0];
        self::assertInstanceOf(AdminModelProfileResponseSchema::class, $profile);
        self::assertSame(1, $profile->getId());
        self::assertInstanceOf(AdminModelPricingResponseSchema::class, $profile->getCurrentPricing());
        self::assertSame('USD', $profile->getCurrentPricing()->getCurrency());
    }

    public function testRequestAuthenticationAndResponse(): void
    {
        $request = new MockResponse('{"agents":[],"total_count":0}', [
            'response_headers' => ['Content-Type' => 'application/json'],
        ]);
        $config = (new Configuration())->setHost('https://example.test')->setAccessToken('token');
        $client = new AgentsApi(new MockHttpClient($request), $config);

        $response = $client->listAgents(5, 10);

        self::assertSame([], $response->getAgents());
        self::assertSame(0, $response->getTotalCount());
        self::assertContains('Authorization: Bearer token', $request->getRequestOptions()['headers']);
        self::assertSame('https://example.test/api/v1/agents/?skip=5&limit=10', $request->getRequestUrl());
    }

    public function testHttpErrorIsReported(): void
    {
        $response = new MockResponse('{"detail":"Forbidden"}', [
            'http_code' => 403,
            'response_headers' => ['Content-Type' => 'application/json'],
        ]);
        $client = new AgentsApi(new MockHttpClient($response));

        try {
            $client->listAgents();
            self::fail('Expected an API exception');
        } catch (ApiException $exception) {
            self::assertSame(403, $exception->getCode());
            self::assertSame('{"detail":"Forbidden"}', $exception->getResponseBody());
        }
    }

    public function testAsyncResponse(): void
    {
        $client = new AgentsApi(new MockHttpClient(new MockResponse('{"agents":[],"total_count":0}')));

        $response = $client->listAgentsAsync()->wait();

        self::assertInstanceOf(AgentListResponseSchema::class, $response);
        self::assertSame(0, $response->getTotalCount());
    }
}
