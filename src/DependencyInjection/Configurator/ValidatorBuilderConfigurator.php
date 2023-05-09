<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\DependencyInjection\Configurator;

use Symfony\Component\Validator\ValidatorBuilder;

final class ValidatorBuilderConfigurator
{
    /**
     * @var iterable $loaders
     */
    private $loaders;

    public function __construct(iterable $loaders)
    {
        $this->loaders = $loaders;
    }

    public function __invoke(ValidatorBuilder $builder): void
    {
        foreach ($this->loaders as $loader) {
            $builder->addLoader($loader);
        }
    }
}
