<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Renderer\Inline;

use League\CommonMark\Node\Inline\Text;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

final class TextRenderer implements NodeRendererInterface
{
    /**
     * @param Text $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        Text::assertInstanceOf($node);

        // A text literal is plain text: escape the characters that would start a link, an
        // image, a code span, raw HTML or an autolink when the output is parsed again
        // (for example text that was written as \[ or &lt; in the input). "~" is escaped
        // because a line starting with "~~~" opens a fenced code block.
        return \strtr($node->getLiteral(), [
            '\\' => '\\\\',
            '`' => '\\`',
            '~' => '\\~',
            '[' => '\\[',
            ']' => '\\]',
            '<' => '\\<',
        ]);
    }
}
