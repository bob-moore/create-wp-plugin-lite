<?php
/**
 * Block name processor.
 *
 * @package Placeholder_Plugin
 * @author  Plugin Author <author@example.com>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://example.com
 */

namespace Placeholder\Plugin\Processors;

/**
 * Processes rendered block markup.
 */
class BlockName
{
	/**
	 * Filter rendered block content.
	 *
	 * @param string              $block_content Rendered block content.
	 * @param array<string,mixed> $block         Parsed block data.
	 *
	 * @return string
	 */
	public function renderBlock( string $block_content, array $block ): string
	{
		return $block_content;
	}
}
