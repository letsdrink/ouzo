<?php
/*
 * Copyright (c) Ouzo contributors, https://github.com/letsdrink/ouzo
 * This file is made available under the MIT License (view the LICENSE file for more information).
 */

namespace Ouzo\ExceptionHandling;

use ErrorException;
use Ouzo\PageNotFoundException;
use Ouzo\Tests\CatchException;
use Ouzo\Tests\Mock\Mock;
use Ouzo\Tests\Mock\MockInterface;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ErrorHandlerTest extends TestCase
{
    #[Test]
    public function shouldRender404OnRouterException()
    {
        //given
        $pageNotFoundException = new PageNotFoundException();
        /** @var Renderer|MockInterface $renderer */
        $renderer = Mock::create(ErrorRenderer::class);
        $handler = new ErrorHandler(new ExceptionHandler($renderer));

        //when
        $handler->handleException($pageNotFoundException);

        //then
        Mock::verify($renderer)->render(Mock::any(), 'exception');
    }

    #[Test]
    public function shouldThrowExceptionOnWarning(): void
    {
        //given
        $handler = new ErrorHandler(new ExceptionHandler(Mock::create(ErrorRenderer::class)));
        $previousErrorReporting = error_reporting(E_ALL);

        //when
        try {
            CatchException::when($handler)->handleError(E_WARNING, 'warning message', __FILE__, __LINE__);
        } finally {
            error_reporting($previousErrorReporting);
        }

        //then
        CatchException::assertThat()->isInstanceOf(ErrorException::class);
    }

    #[Test]
    public function shouldIgnoreWarningSuppressedWithAtOperator(): void
    {
        //given
        $handler = new ErrorHandler(new ExceptionHandler(Mock::create(ErrorRenderer::class)));
        set_error_handler(fn(...$args) => $handler->handleError(...$args), E_ALL);

        try {
            //when
            $result = @file_get_contents('/nonexistent/file');
        } finally {
            restore_error_handler();
        }

        //then
        $this->assertFalse($result);
    }
}
