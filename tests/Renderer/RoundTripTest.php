<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Tests\Renderer;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Parser\MarkdownParser;
use League\CommonMark\Renderer\HtmlRenderer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Wnx\CommonmarkMarkdownRenderer\MarkdownRendererExtension;
use Wnx\CommonmarkMarkdownRenderer\Renderer\MarkdownRenderer;

/**
 * Rendering a document back to Markdown must not change what the Markdown means:
 * converting the input and the rendered output to HTML has to give the same result.
 */
final class RoundTripTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function markdownProvider(): array
    {
        return [
            // Link and image titles that contain a double quote or a backslash.
            'link title with double quotes and parenthesis' => ["[docs](https://example.com 'say \"hi\") [x](https://example.org) (\"')"],
            'link title ending in a backslash' => ["[docs](https://example.com 'C:\\\\')"],
            'link title without special characters' => ['[docs](https://example.com "Docs")'],
            'image title with double quotes and parenthesis' => ["![pic](https://example.com/a.png 'say \"hi\") <span>x</span> (\"')"],
            'image title without special characters' => ['![pic](https://example.com/a.png "Picture")'],

            // Text in which Markdown syntax was escaped or written as entities.
            'escaped brackets' => ['\\[not a link\\](https://example.com)'],
            'escaped backticks' => ['\\`not code\\`'],
            'escaped backslash' => ['a \\\\ b'],
            'entity encoded angle brackets' => ['a &lt;span&gt; b'],
            'plain less-than sign' => ['1 < 2'],
            'link text with escaped brackets' => ['[\\[x\\]](https://example.com)'],
            'image alt with escaped angle bracket' => ['![a \\<b> c](https://example.com/a.png)'],

            // Code spans whose content contains backticks or surrounding spaces.
            'code span containing a backtick' => ['``a ` <span>b</span>``'],
            'code span starting with a backtick' => ['`` `a ``'],
            'code span ending with a backtick' => ['`` a` ``'],
            'code span with surrounding spaces' => ['`  a  `'],
            'code span with html' => ['`<span>`'],
            'plain code span' => ['`code`'],

            // Destinations that must not end the link early (the title would become plain text).
            'link destination with a parenthesis and a title' => ['[docs](<https://example.com/a)b> "a <span>b</span>")'],
            'image destination with a parenthesis and a title' => ['![pic](<https://example.com/a)b.png> "a <span>b</span>")'],
            'link destination with balanced parentheses' => ['[docs](https://example.com/a_(b))'],
            'link with an empty destination and a title' => ['[docs](<> "a b")'],
            'image with an empty destination and a title' => ['![pic](<> "a b")'],

            // Text that would open a fenced code block at the start of a line.
            'escaped tilde fence' => ["a\n\\~~~\nb"],

            // Block quotes whose content spans several lines.
            'block quote with two paragraphs' => ["> a\n>\n> b"],
            'block quote with a multi-line paragraph' => ["> a\n> b"],
        ];
    }

    #[Test]
    #[DataProvider('markdownProvider')]
    public function it_renders_markdown_that_means_the_same_as_the_input(string $markdown): void
    {
        $environment = new Environment();
        $environment->addExtension(new MarkdownRendererExtension());

        $rendered = (new MarkdownRenderer($environment))
            ->renderDocument((new MarkdownParser($environment))->parse($markdown))
            ->getContent();

        $this->assertSame(
            self::toHtml($markdown),
            self::toHtml($rendered),
            "Rendered Markdown: {$rendered}",
        );
    }

    /**
     * @return array<string, array{string}>
     */
    public static function inertContentProvider(): array
    {
        return [
            'link title' => ["[docs](https://example.com 'a\") [x](javascript:void(0)) <span>x</span> (\"')"],
            'image title' => ["![pic](https://example.com/a.png 'a\") [x](javascript:void(0)) <span>x</span> (\"')"],
            'escaped text' => ['\\[x\\](javascript:void(0)) &lt;span&gt;x&lt;/span&gt;'],
            'code span' => ['``a ` <span>x</span>``'],
            'link destination with a parenthesis' => ['[docs](<https://example.com/a)b> "a <span>x</span>")'],
            'image destination with a parenthesis' => ['![pic](<https://example.com/a)b.png> "a <span>x</span>")'],
            // allow_unsafe_links=false empties the destination; the title must stay a title.
            'unsafe link with a title' => ['[docs](javascript:void(0) "a <span>x</span>")'],
            'unsafe image with a title' => ['![pic](javascript:void(0) "a <span>x</span>")'],
            // Only the first line of a block quote was prefixed, so code lines fell out of the quote.
            'fenced code in a block quote' => ["> ```\n> [x](javascript:void(0))\n> <span>x</span>\n> ```"],
            'indented code in a block quote' => [">     [x](javascript:void(0))\n>     <span>x</span>"],
            // An escaped "~~~" came back as a fence that closed on a "~~~" inside a later code block.
            'escaped tilde fence' => ["a\n\\~~~\n\n```\n~~~\n[x](javascript:void(0)) <span>x</span>\n```"],
        ];
    }

    #[Test]
    #[DataProvider('inertContentProvider')]
    public function it_does_not_turn_inert_content_into_raw_html_or_unsafe_links(string $markdown): void
    {
        $environment = new Environment(['html_input' => 'strip', 'allow_unsafe_links' => false]);
        $environment->addExtension(new MarkdownRendererExtension());

        $rendered = (new MarkdownRenderer($environment))
            ->renderDocument((new MarkdownParser($environment))->parse($markdown))
            ->getContent();

        // Convert the rendered Markdown with league/commonmark's defaults (raw HTML and all links allowed).
        $html = self::toHtml($rendered);

        $this->assertStringNotContainsString('<span', $html, "Rendered Markdown: {$rendered}");
        $this->assertStringNotContainsString('href="javascript:', $html, "Rendered Markdown: {$rendered}");
    }

    /**
     * Convert Markdown to HTML with league/commonmark's default configuration.
     */
    private static function toHtml(string $markdown): string
    {
        $environment = new Environment();
        $environment->addExtension(new CommonMarkCoreExtension());

        $document = (new MarkdownParser($environment))->parse($markdown);

        return (new HtmlRenderer($environment))->renderDocument($document)->getContent();
    }
}
