<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Renderer\Inline;

use League\CommonMark\Extension\CommonMark\Node\Inline\Code;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

final class CodeRenderer implements NodeRendererInterface
{
    /**
     * @param Code $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        Code::assertInstanceOf($node);

        $content = $node->getLiteral();

        // The original delimiter is not kept on the node. Use a backtick run longer than any
        // run inside the content, so a backtick in the content cannot close the span early.
        $delimiter = \str_repeat('`', self::longestBacktickRun($content) + 1);

        // CommonMark strips one space from each side of a span that starts and ends with a
        // space. Pad the content when it starts or ends with a backtick (it would merge with
        // the delimiter) or with spaces on both sides (they would be stripped on the next parse).
        $touchesBacktick = \str_starts_with($content, '`') || \str_ends_with($content, '`');
        $wrappedInSpaces = \str_starts_with($content, ' ') && \str_ends_with($content, ' ') && \trim($content, ' ') !== '';
        if ($touchesBacktick || $wrappedInSpaces) {
            $content = " {$content} ";
        }

        return $delimiter . $content . $delimiter;
    }

    private static function longestBacktickRun(string $content): int
    {
        $longest = 0;
        if (\preg_match_all('/`+/', $content, $matches) > 0) {
            foreach ($matches[0] as $run) {
                $longest = \max($longest, \strlen($run));
            }
        }

        return $longest;
    }
}
