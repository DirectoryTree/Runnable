<?php

namespace DirectoryTree\Runnable;

use Closure;
use Illuminate\Contracts\Container\Container;
use Mockery;
use Mockery\MockInterface;

class Runner
{
    /**
     * The registered runnable fakes.
     *
     * @var array<class-string, MockInterface>
     */
    protected array $fakes = [];

    /**
     * Create a new runner.
     */
    public function __construct(
        protected Container|Closure $container
    ) {}

    /**
     * Run the class or instance supplied as the first argument.
     */
    public function execute(mixed ...$arguments): mixed
    {
        $runnable = array_shift($arguments);

        $class = is_object($runnable) ? $runnable::class : $runnable;

        if (isset($this->fakes[$class])) {
            $runnable = $this->fakes[$class];
        } elseif (is_string($runnable)) {
            $runnable = $this->container()->make($runnable);
        }

        return $runnable->handle(...$arguments);
    }

    /**
     * Resolve the container for the current operation.
     */
    protected function container(): Container
    {
        return $this->container instanceof Closure ? ($this->container)() : $this->container;
    }

    /**
     * Register a fake for runnable execution and container resolution.
     *
     * @template T of object
     *
     * @param  class-string<T>  $runnable
     * @return MockInterface&T
     */
    public function fake(string $runnable, mixed $result = null): MockInterface
    {
        $fake = Mockery::mock($runnable);

        $expectation = $fake->shouldReceive('handle');

        if ($result instanceof Closure) {
            $expectation->andReturnUsing($result);
        } elseif (func_num_args() > 1) {
            $expectation->andReturn($result);
        }

        $this->container()->bind($runnable, fn () => $fake);

        return $this->fakes[$runnable] = $fake;
    }
}
