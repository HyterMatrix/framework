<?php

declare(strict_types=1);

namespace think\tests;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use think\App;
use think\Container;
use think\exception\Handle;
use think\facade\App as AppFacade;
use think\Request;

class FrameworkReleaseTest extends TestCase
{
    private Container $previous;
    private App $app;
    private Request $request;

    protected function setUp(): void
    {
        $this->previous = Container::getInstance();
        $this->app = new App(__DIR__);
        $this->request = new Request();
        $this->app->instance('request', $this->request);
        $this->app->config->set(['error_message' => 'Please try again.'], 'app');
    }

    protected function tearDown(): void
    {
        Container::setInstance($this->previous);
    }

    public function testVersionIsConsistentAcrossEntryPoints(): void
    {
        $this->assertMatchesRegularExpression('/^\d+\.\d+\.\d+(?:\.\d+)?$/', App::VERSION);
        $this->assertSame(App::VERSION, app()->version());
        $this->assertSame(App::VERSION, AppFacade::version());
    }

    public function testProductionErrorPageDoesNotIdentifyFramework(): void
    {
        $html = $this->renderFailure();
        $this->assertStringContainsString('Please try again.', $html);
        $this->assertStringNotContainsString('Internal detail', $html);
        $this->assertStringNotContainsStringIgnoringCase('HyterMatrix', $html);
        $this->assertStringNotContainsString(App::VERSION, $html);
        $this->assertNoUpstreamBranding($html);
    }

    public function testDebugPageKeepsDiagnosticsAndShowsLocalVersion(): void
    {
        $this->app->debug(true);
        $html = $this->renderFailure();
        $this->assertStringContainsString('Internal detail', $html);
        $this->assertStringContainsString('Call Stack', $html);
        $this->assertStringContainsString('HyterMatrix Framework v' . App::VERSION, $html);
        $this->assertNoUpstreamBranding($html);
    }

    private function assertNoUpstreamBranding(string $html): void
    {
        $this->assertStringNotContainsStringIgnoringCase('thinkphp', $html);
        $this->assertStringNotContainsString('十年磨一剑', $html);
        $this->assertStringNotContainsString('官方手册', $html);
    }

    public function testProductionJsonRetainsTheOriginalSchema(): void
    {
        $this->request->withServer(['HTTP_ACCEPT' => 'application/json']);
        $this->assertSame(
            ['code' => 0, 'message' => 'Please try again.'],
            json_decode($this->renderFailure(), true, 512, JSON_THROW_ON_ERROR)
        );
    }

    private function renderFailure(): string
    {
        $response = (new Handle($this->app))->render($this->request, new RuntimeException('Internal detail'));
        $this->assertSame(500, $response->getCode());

        return $response->getContent();
    }
}
