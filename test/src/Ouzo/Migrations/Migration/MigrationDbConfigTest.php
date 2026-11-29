<?php
/*
 * Copyright (c) Ouzo contributors, https://github.com/letsdrink/ouzo
 * This file is made available under the MIT License (view the LICENSE file for more information).
 */

namespace Ouzo\Migration;

use Ouzo\Tests\Assert;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputDefinition;
use Symfony\Component\Console\Input\InputOption;

class MigrationDbConfigTest extends TestCase
{
    #[Test]
    public function shouldMaskPasswordWhenConvertedToString(): void
    {
        //given
        $config = new MigrationDbConfig($this->input(['--db_pass' => 'secret-password', '--db_user' => 'ouzo']));

        //when
        $string = (string)$config;

        //then
        Assert::thatString($string)
            ->doesNotContain('secret-password')
            ->contains('<pass> => "********"')
            ->contains('<user> => "ouzo"');
    }

    #[Test]
    public function shouldKeepPasswordInArrayUsedToConnect(): void
    {
        //given
        $config = new MigrationDbConfig($this->input(['--db_pass' => 'secret-password']));

        //when
        $array = $config->toArray();

        //then
        Assert::thatArray($array)->containsKeyAndValue(['pass' => 'secret-password']);
    }

    private function input(array $options): ArrayInput
    {
        $definition = new InputDefinition(array_map(
            fn(string $name) => new InputOption($name, null, InputOption::VALUE_REQUIRED),
            ['db_name', 'db_user', 'db_pass', 'db_host', 'db_port', 'db_driver']
        ));
        return new ArrayInput($options, $definition);
    }
}
