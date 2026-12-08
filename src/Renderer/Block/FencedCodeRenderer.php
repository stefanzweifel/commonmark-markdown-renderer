<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Renderer\Block;

use League\CommonMark\Extension\CommonMark\Node\Block\FencedCode;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

final class FencedCodeRenderer implements NodeRendererInterface
{
    /**
     * @param FencedCode $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        FencedCode::assertInstanceOf($node);

        $attrs = $node->data->getData('attributes');

        $infoWords = $node->getInfoWords();
        $language = null;
        if (\count($infoWords) !== 0 && $infoWords[0] !== '') {
            $attrs->append('class', 'language-' . $infoWords[0]);
            $language = $infoWords[0];
        }

        $content = $node->getLiteral();
        $delimiter = str_repeat($node->getChar(), $node->getLength());
        $offset = str_repeat(' ', $node->getOffset());

        if ($content === '') {
            return <<<TXT
            {$offset}{$delimiter}{$language}
            {$offset}{$delimiter}
            TXT;
        }

        // A parsed literal ends with a newline, and the closing fence below
        // starts on a new line too. Drop the literal's own newline, or every
        // render adds a blank line at the end of the block.
        if (str_ends_with($content, "\n")) {
            $content = substr($content, 0, -1);
        }

        return <<<TXT
        {$offset}{$delimiter}{$language}
        {$offset}{$content}
        {$offset}{$delimiter}
        TXT;
    }
}
