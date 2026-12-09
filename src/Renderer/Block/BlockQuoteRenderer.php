<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Renderer\Block;

use League\CommonMark\Extension\CommonMark\Node\Block\BlockQuote;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

final class BlockQuoteRenderer implements NodeRendererInterface
{
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        BlockQuote::assertInstanceOf($node);

        $content = $childRenderer->renderNodes($node->children());

        // Prefix every line. With only the first line prefixed, the other lines of a fenced or
        // indented code block fall out of the quote and are parsed as Markdown again.
        $lines = [];
        foreach (\explode("\n", $content) as $line) {
            $lines[] = $line === '' ? '>' : "> {$line}";
        }

        return \implode("\n", $lines);
    }
}
