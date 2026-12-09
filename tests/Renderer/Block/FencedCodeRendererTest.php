<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Tests\Renderer\Block;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Node\Block\Document;
use League\CommonMark\Parser\MarkdownParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wnx\CommonmarkMarkdownRenderer\MarkdownRendererExtension;
use Wnx\CommonmarkMarkdownRenderer\Renderer\Block\FencedCodeRenderer;
use Wnx\CommonmarkMarkdownRenderer\Renderer\MarkdownRenderer;
use Wnx\CommonmarkMarkdownRenderer\Tests\Support\FakeChildNodeRenderer;

final class FencedCodeRendererTest extends TestCase
{
    private FencedCodeRenderer $renderer;

    protected function setUp(): void
    {
        $this->renderer = new FencedCodeRenderer();
    }

    /**
     * @param array<int> $fencedArgs
     */
    #[Test]
    #[DataProvider('provide_fenced_code')]
    public function it_renders_fenced_code(array $fencedArgs, string $expected): void
    {
        $document = new Document();

        $block = new FencedCode(...$fencedArgs);
        $block->setInfo('php');
        $block->setLiteral('echo "hello world!";');
        $block->data->set('attributes', ['id' => 'foo', 'class' => 'bar']);

        $document->appendChild($block);

        $fakeRenderer = new FakeChildNodeRenderer();

        $result = $this->renderer->render($block, $fakeRenderer);

        $this->assertEquals($expected, $result);
    }

    #[Test]
    #[DataProvider('provide_parsed_literals')]
    public function it_renders_the_literal_of_a_parsed_block_without_an_extra_blank_line(string $literal, string $expected): void
    {
        $block = new FencedCode(3, '`', 0);
        $block->setInfo('php');
        $block->setLiteral($literal);

        $result = $this->renderer->render($block, new FakeChildNodeRenderer());

        $this->assertSame($expected, $result);
    }

    /**
     * @return array<string, array{literal: string, expected: string}>
     */
    public static function provide_parsed_literals(): array
    {
        return [
            'one line' => [
                'literal' => "echo 1;\n",
                'expected' => "```php\necho 1;\n```",
            ],
            'blank line inside' => [
                'literal' => "echo 1;\n\necho 2;\n",
                'expected' => "```php\necho 1;\n\necho 2;\n```",
            ],
            'only a blank line' => [
                'literal' => "\n",
                'expected' => "```php\n\n```",
            ],
            'empty' => [
                'literal' => '',
                'expected' => "```php\n```",
            ],
        ];
    }

    #[Test]
    public function it_renders_a_parsed_block_the_same_every_time(): void
    {
        $environment = new Environment();
        $environment->addExtension(new MarkdownRendererExtension());
        $parser = new MarkdownParser($environment);
        $renderer = new MarkdownRenderer($environment);

        $markdown = "```php\necho 1;\n```";

        $once = (string) $renderer->renderDocument($parser->parse($markdown));
        $twice = (string) $renderer->renderDocument($parser->parse($once));

        $this->assertSame($markdown, $once);
        $this->assertSame($markdown, $twice);
    }

    /**
     * @return array<string, array<string, array<int, int|string>|string>>
     */
    public function provide_fenced_code(): array
    {
        return [
            'tilde as char' => [
                'fencedArgs' => [3, '~', 0],
                'expected' => <<<TXT
                ~~~php
                echo "hello world!";
                ~~~
                TXT
            ],
            'backtick as char' => [
                'fencedArgs' => [3, '`', 0],
                'expected' => <<<TXT
                ```php
                echo "hello world!";
                ```
                TXT
            ],
            'offset and >3 chars' => [
                'fencedArgs' => [5, '`', 2],
                'expected' => <<<TXT
                  `````php
                  echo "hello world!";
                  `````
                TXT
            ],
        ];
    }
}
