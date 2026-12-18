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

use BrightNucleus\CustomContent\CustomTaxonomy\Argument;
use BrightNucleus\CustomContent\CustomTaxonomy\Capability;
use BrightNucleus\CustomContent\CustomTaxonomy\Label;
use BrightNucleus\CustomContent\CustomTaxonomy\Name;
use BrightNucleus\CustomContent\Exception\ReservedTermException;
use BrightNucleus\Config\ConfigFactory;
use BrightNucleus\CustomContent\CustomTaxonomy;
use Brain\Monkey\Functions;
use Mockery;

/**
 * Class CustomTaxonomyTest.
 *
 * @covers \BrightNucleus\CustomContent\AbstractContentType
 * @covers \BrightNucleus\CustomContent\CustomTaxonomy
 * @covers \BrightNucleus\CustomContent\CustomTaxonomy\ArgumentCollection
 *
 * @since  0.1.0
 *
 * @author Alain Schlesser <alain.schlesser@gmail.com>
 */
class CustomTaxonomyTest extends TestCase {

	/**
	 * Test whether the class can be instantiated.
	 *
	 * @since 0.1.0
	 */
	public function testClassInstantiation() {
		$config = ConfigFactory::create( [ ] );
		$object = new CustomTaxonomy( $config );
		$this->assertInstanceOf(
			'BrightNucleus\CustomContent\CustomTaxonomy',
			$object
		);
	}

	/**
	 * Test whether a taxonomy can be registered for multiple post types.
	 *
	 * @since 0.1.0
	 */
	public function testRegistration() {
		$config = ConfigFactory::create( [
			'test' => [
				Argument::SHOW_IN_REST => true,
				Argument::CAPABILITIES => [ Capability::ASSIGN_TERMS => 'assign_tests' ],
				Argument::LABELS       => [ Label::MENU_NAME => 'Test menu' ],
				Argument::NAMES        => [
					Name::SINGULAR_NAME_UC => 'Test',
					Name::SINGULAR_NAME_LC => 'test',
					Name::PLURAL_NAME_UC   => 'Tests',
					Name::PLURAL_NAME_LC   => 'tests',
				],
				Argument::POST_TYPES   => [ 'post', 'page' ],
			],
		] );
		$object = new CustomTaxonomy( $config );
		$this->assertInstanceOf(
			'BrightNucleus\CustomContent\CustomTaxonomy',
			$object
		);

		Functions\expect( 'register_taxonomy' )
		         ->once()
		         ->with(
			         'test',
			         [ 'post', 'page' ],
			         Mockery::capture( $registered )
		         );
		$object->register();
		$this->assertTrue( $registered['show_in_rest'] );
		$this->assertSame( 'assign_tests', $registered['capabilities']['assign_terms'] );
		$this->assertSame( 'manage_categories', $registered['capabilities']['edit_terms'] );
		$this->assertSame( 'Test menu', $registered['labels']['menu_name'] );
		$this->assertSame( 'Edit Test', $registered['labels']['edit_item'] );
	}

	/**
	 * Reject reserved names before calling WordPress.
	 *
	 * @since 0.1.0
	 * @uses \BrightNucleus\CustomContent\Exception\ReservedTermException
	 */
	public function testReservedTermThrowsException() {
		$config = ConfigFactory::create( [
			'post' => [
				Argument::NAMES => [
					Name::SINGULAR_NAME_UC => 'Post',
					Name::SINGULAR_NAME_LC => 'post',
					Name::PLURAL_NAME_UC   => 'Posts',
					Name::PLURAL_NAME_LC   => 'posts',
				],
			],
		] );
		$object = new CustomTaxonomy( $config );
		$this->assertInstanceOf(
			'BrightNucleus\CustomContent\CustomTaxonomy',
			$object
		);

		$this->expectException( ReservedTermException::class );
		$this->expectExceptionMessage( 'reserved term: post' );
		Functions\expect( 'register_taxonomy' )->never();
		$object->register();
	}
}
