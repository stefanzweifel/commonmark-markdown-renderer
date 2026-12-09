<?php

declare(strict_types=1);

namespace Wnx\CommonmarkMarkdownRenderer\Renderer\Inline;

use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\RegexHelper;
use League\Config\ConfigurationAwareInterface;
use League\Config\ConfigurationInterface;

final class ImageRenderer implements NodeRendererInterface, ConfigurationAwareInterface
{
    private ConfigurationInterface $config;

    /**
     * @param Image $node
     *
     * {@inheritDoc}
     *
     * @psalm-suppress MoreSpecificImplementedParamType
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string
    {
        Image::assertInstanceOf($node);

        /** @var array<string, string> $attrs */
        $attrs = $node->data->get('attributes');

        $forbidUnsafeLinks = ! $this->config->get('allow_unsafe_links');
        if ($forbidUnsafeLinks && RegexHelper::isLinkPotentiallyUnsafe($node->getUrl())) {
            $attrs['src'] = '';
        } else {
            $attrs['src'] = $node->getUrl();
        }

        $alt = $childRenderer->renderNodes($node->children());
        // Remove HTML tags from the alt text, but not text that TextRenderer escaped as "\<".
        $alt = \preg_replace('/(?<!\\\\)\<[^>]*alt="([^"]*)"[^>]*\>/', '$1', $alt);
        $attrs['alt'] = \preg_replace('/(?<!\\\\)\<[^>]*\>/', '', $alt ?? '');

        $destination = self::escapeDestination($attrs['src']);

        if (($title = $node->getTitle()) !== null) {
            $attrs['title'] = self::escapeTitle($title);
            // An empty destination followed by a title must be written as "<>", or the title
            // is read as the destination (or the image does not parse at all).
            $destination = $destination === '' ? '<>' : $destination;

            return "![{$attrs['alt']}]({$destination} \"{$attrs['title']}\")";
        }

        return "![{$attrs['alt']}]({$destination})";
    }

    /**
     * Escape a destination so it parses back as the same destination. A ")" would otherwise
     * end the image early and leave the rest (including the title) as plain Markdown.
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
