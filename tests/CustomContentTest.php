<?php
/**
 * Bright Nucleus Custom Content.
 *
 * Config-driven WordPress Custom Post Types And Custom Taxonomies.
 *
 * @package   BrightNucleus\CustomContent
 * @author    Alain Schlesser <alain.schlesser@gmail.com>
 * @license   MIT
 * @link      https://www.brightnucleus.com/
 * @copyright 2016 Alain Schlesser, Bright Nucleus
 */

namespace BrightNucleus\CustomContent\Tests;

use BrightNucleus\CustomContent\CustomPostType\Argument as CPTArgument;
use BrightNucleus\CustomContent\CustomPostType\Name as CPTName;
use BrightNucleus\CustomContent\CustomTaxonomy\Argument as TaxArgument;
use BrightNucleus\CustomContent\CustomTaxonomy\Name as TaxName;
use BrightNucleus\CustomContent\AbstractContentType;
use BrightNucleus\CustomContent\CustomContent;
use BrightNucleus\Config\ConfigFactory;
use BrightNucleus\Config\Loader;
use Brain\Monkey\Functions;
use Mockery;

/**
 * Class CustomContentTest.
 *
 * @since  0.1.0
 *
 * @author Alain Schlesser <alain.schlesser@gmail.com>
 */
class CustomContentTest extends TestCase {

	/**
	 * Load the file directly so ConfigFactory's empty fallback cannot hide an include error.
	 *
	 * @coversNothing
	 */
	public function testDefaultsLoadUnderThePackageNamespace() {
		$defaults = Loader::load( dirname( __DIR__ ) . '/config/defaults.php' );
		$types    = $defaults['BrightNucleus']['CustomContent'];
		$post     = $types['CustomPostType'][ AbstractContentType::DEFAULTS ];
		$taxonomy = $types['CustomTaxonomy'][ AbstractContentType::DEFAULTS ];
		$this->assertSame( 'Element', $post[ CPTArgument::NAMES ][ CPTName::SINGULAR_NAME_UC ] );
		$this->assertSame( 'Taxonomies', $taxonomy[ TaxArgument::NAMES ][ TaxName::PLURAL_NAME_UC ] );
	}

	/**
	 * Test whether the class can be instantiated.
	 *
	 * @since 0.1.0
	 * @covers \BrightNucleus\CustomContent\CustomContent::__construct
	 */
	public function testClassInstantiation() {
		$config = ConfigFactory::create( [ ] );
		$object = new CustomContent( $config );
		$this->assertInstanceOf(
			'BrightNucleus\CustomContent\CustomContent',
			$object
		);
	}

	/**
	 * Test whether a post type can be registered.
	 *
	 * @since 0.1.0
	 * @covers \BrightNucleus\CustomContent\CustomContent::register
	 * @covers \BrightNucleus\CustomContent\CustomContent::registerContentType
	 * @uses \BrightNucleus\CustomContent\CustomContent::__construct
	 * @uses \BrightNucleus\CustomContent\AbstractContentType
	 * @uses \BrightNucleus\CustomContent\CustomPostType
	 * @uses \BrightNucleus\CustomContent\CustomPostType\ArgumentCollection
	 * @uses \BrightNucleus\CustomContent\CustomTaxonomy
	 * @uses \BrightNucleus\CustomContent\CustomTaxonomy\ArgumentCollection
	 */
	public function testRegistration() {
		$config = ConfigFactory::create( [
			'CustomPostType' => [
				'cpt' => [
					CPTArgument::NAMES      => [
						CPTName::SINGULAR_NAME_UC => 'CPT',
						CPTName::SINGULAR_NAME_LC => 'cpt',
						CPTName::PLURAL_NAME_UC   => 'CPTs',
						CPTName::PLURAL_NAME_LC   => 'cpts',
					],
					CPTArgument::TAXONOMIES => [ 'post', 'page' ],
				],
			],
			'CustomTaxonomy' => [
				'tax' => [
					TaxArgument::NAMES      => [
						TaxName::SINGULAR_NAME_UC => 'Tax',
						TaxName::SINGULAR_NAME_LC => 'tax',
						TaxName::PLURAL_NAME_UC   => 'Taxos',
						TaxName::PLURAL_NAME_LC   => 'taxos',
					],
					TaxArgument::POST_TYPES => [ 'cpt' ],
				],
			],
		] );
		$object = new CustomContent( $config );
		$this->assertInstanceOf(
			'BrightNucleus\CustomContent\CustomContent',
			$object
		);

		Functions\expect( 'register_post_type' )
		         ->once()
		         ->with(
			         'cpt',
			         Mockery::capture( $post )
		         );
		Functions\expect( 'register_taxonomy' )
		         ->once()
		         ->with(
			         'tax',
			         [ 'cpt' ],
			         Mockery::capture( $taxonomy )
		         );
		$object->register();
		$this->assertSame( 'CPTs', $post['labels']['name'] );
		$this->assertSame( [ 'post', 'page' ], $post['taxonomies'] );
		$this->assertSame( 'Taxos', $taxonomy['labels']['name'] );
		$this->assertSame( 'Edit Tax', $taxonomy['labels']['edit_item'] );
	}
}
