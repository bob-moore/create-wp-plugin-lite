<?php
/**
 * Block provider.
 *
 * @package Placeholder_Plugin
 * @author  Plugin Author <author@example.com>
 * @license GPL-2.0-or-later https://www.gnu.org/licenses/gpl-2.0.html
 * @link    https://example.com
 */

namespace Placeholder\Plugin\Providers;

use Placeholder\Plugin\Services;

/**
 * Registers plugin blocks.
 */
class Blocks
{
	/**
	 * Constructor.
	 *
	 * @param Services\FilePathResolver $file_path_resolver File path resolver.
	 */
	public function __construct(
		protected Services\FilePathResolver $file_path_resolver
	) {}

	/**
	 * Register plugin blocks.
	 *
	 * @return void
	 */
	public function registerBlocks(): void
	{
		$blocks_path   = $this->file_path_resolver->resolve( 'build' );
		$manifest_path = $this->file_path_resolver->resolve( 'build/blocks-manifest.php' );

		if ( ! is_file( $manifest_path ) ) {
			return;
		}

		if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
			wp_register_block_types_from_metadata_collection( $blocks_path, $manifest_path );

			return;
		}

		$manifest = include $manifest_path;

		if ( ! is_array( $manifest ) ) {
			return;
		}

		foreach ( array_keys( $manifest ) as $block_name ) {
			if ( is_string( $block_name ) ) {
				register_block_type(
					$this->file_path_resolver->resolve( "build/{$block_name}" )
				);
			}
		}
	}
}
