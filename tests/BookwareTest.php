<?php

use ReleaseParser\ReleaseParser;

test( 'Bookware #1', function () {
	$parser = new ReleaseParser( 'PluralSight.Microsoft.Azure.Network.Engineer-secure.And.Monitor.Networks.Bookware-KNiSO', '0day' );

	expect( $parser->get( 'title' ) )->toBe( 'Microsoft Azure Network Engineer-secure And Monitor Networks' )
		->and( $parser->get( 'group' ) )->toBe( 'KNiSO' )
		->and( $parser->get( 'source' ) )->toBe( 'PluralSight' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' )
		->and( $parser->get( 'section' ) )->toBe( 'BOOKWARE-0DAY' );
} );

test( 'Bookware #2 - With language', function () {
	$parser = new ReleaseParser( 'UDEMY.Desarrollando.el.Sistema.SysCarteleria.v2.Visual.FoxPro.SPANISH.BOOKWARE-iLEARN', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Desarrollando el Sistema SysCarteleria v2 Visual FoxPro' )
		->and( $parser->get( 'group' ) )->toBe( 'iLEARN' )
		->and( $parser->get( 'source' ) )->toBe( 'Udemy' )
		->and( $parser->get( 'language' ) )->toBe( [ 'es' => 'Spanish' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' );
} );

test( 'Bookware #3 - With version (update)', function () {
	$parser = new ReleaseParser( 'PluralSight.Angular.Getting.Started.UPDATED.20220706.Bookware-KNiSO', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Angular Getting Started' )
		->and( $parser->get( 'group' ) )->toBe( 'KNiSO' )
		->and( $parser->get( 'source' ) )->toBe( 'PluralSight' )
		->and( $parser->get( 'version' ) )->toBe( '20220706' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' );
} );

test( 'Bookware #4 - Provider prefix without a Bookware tag', function () {
	$parser = new ReleaseParser( 'UDEMY.Introduction.To.PHP-KNiSO' );

	expect( $parser->get( 'source' ) )->toBe( 'Udemy' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' )
		->and( $parser->get( 'section' ) )->toBe( 'BOOKWARE' );
} );
