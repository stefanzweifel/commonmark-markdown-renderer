<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Renderer\Inline;

use League\CommonMark\Extension\CommonMark\Node\Inline\Link;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\RegexHelper;
use League\Config\ConfigurationAwareInterface;
use League\Config\ConfigurationInterface;

final class LinkRenderer implements NodeRendererInterface, ConfigurationAwareInterface
{
    private ConfigurationInterface $config;

    /**
     * @param Link $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        Link::assertInstanceOf($node);

        /** @var array<string, string> $attrs */
        $attrs = $node->data->get('attributes');

        $forbidUnsafeLinks = ! $this->config->get('allow_unsafe_links');
        if ($forbidUnsafeLinks && RegexHelper::isLinkPotentiallyUnsafe($node->getUrl())) {
            $attrs['href'] = '';
        } else {
            $attrs['href'] = $node->getUrl();
        }

        if (($title = $node->getTitle()) !== null) {
            $attrs['title'] = self::escapeTitle($title);
        }

        $title = $childRenderer->renderNodes($node->children());
        $destination = self::escapeDestination($attrs['href']);

        if ($node->getTitle() !== null) {
            // An empty destination followed by a title must be written as "<>", or the title
            // is read as the destination (or the link does not parse at all).
            $destination = $destination === '' ? '<>' : $destination;

            return "[$title]({$destination} \"{$attrs['title']}\")";
        }

        return "[$title]({$destination})";
    }

    /**
     * Escape a destination so it parses back as the same destination. A ")" would otherwise
     * end the link early and leave the rest (including the title) as plain Markdown.
     */
    private static function escapeDestination(string $url): string
    {
        // Spaces and angle brackets are only allowed in the <...> form; line endings in neither.
        if (\preg_match('/[\s<>]/', $url) === 1) {
            return '<' . \strtr($url, ['\\' => '\\\\', '<' => '\\<', '>' => '\\>', "\n" => '%0A', "\r" => '%0D']) . '>';
        }

        return \strtr($url, ['\\' => '\\\\', '(' => '\\(', ')' => '\\)']);
    }

    /**
     * Escape a title for the double-quoted title form, so a quote or a trailing backslash
     * in the title cannot end it early.
     */
    private static function escapeTitle(string $title): string
    {
        return \strtr($title, ['\\' => '\\\\', '"' => '\\"']);
    }

    public function setConfiguration(ConfigurationInterface $configuration): void
    {
        $this->config = $configuration;
    }
}
