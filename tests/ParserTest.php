<?php

use ReleaseParser\ReleaseParser;
use ReleaseParser\ReleasePatterns;

test( 'Composer loads the parser without global class aliases', function () {
	expect( class_exists( ReleaseParser::class ) )->toBeTrue()
		->and( class_exists( ReleasePatterns::class ) )->toBeTrue()
		->and( class_exists( 'ReleaseParser', false ) )->toBeFalse()
		->and( class_exists( 'ReleasePatterns', false ) )->toBeFalse();
} );

test( 'Parser can start empty and process multiple releases independently', function () {
	$parser = new ReleaseParser();
	expect( $parser->get( 'release' ) )->toBeNull()
		->and( $parser->get( 'section' ) )->toBeNull()
		->and( $parser->isType( 'music' ) )->toBeFalse()
		->and( (string) $parser )->toBe( '' );

	$first = $parser->parse( 'Deadwind.S01E01.German.1080p.WEB.x264.iNTERNAL-BiGiNT' );
	expect( $first )->toBe( $parser )
		->and( $parser->get( 'section' ) )->toBe( 'TV-WEB-HD-X264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->has( 'episode' ) )->toBeTrue()
		->and( $parser->hasAttribute( 'web', 'source' ) )->toBeTrue()
		->and( $parser->hasAttribute( 1, 'episode' ) )->toBeTrue()
		->and( $parser->hasAttribute( [ 2, '1' ], 'episode' ) )->toBeTrue()
		->and( $parser->hasAttribute( 'german', 'language' ) )->toBeTrue()
		->and( $parser->hasAttribute( 'de', 'language' ) )->toBeFalse();
	$data = $parser->getAll();
	expect( $data )->toBe( $parser->data );

	$parser->parse( 'Casino.Inc-iND', 'MP3' );
	expect( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3' )
		->and( $parser->has( 'episode' ) )->toBeFalse()
		->and( $parser->get( 'language' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBeNull()
		->and( $parser->get( 'resolution' ) )->toBeNull()
		->and( $data['episode'] )->toBe( 1 )
		->and( $parser->parse() )->toBe( $parser )
		->and( $parser->get( 'release' ) )->toBe( 'Casino.Inc-iND' )
		->and( $parser->parse( 'Casino.Inc-iND' )->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'PRE' );
} );

test( 'Debug CLI accepts a release and section', function () {
	$argv = [ 'debug.php', 'Casino.Inc-iND', 'MP3' ];
	ob_start();
	try
	{
		require __DIR__ . '/debug.php';
		$output = ob_get_contents();
	}
	finally
	{
		ob_end_clean();
	}

	expect( $output )->toContain( '[Original] Casino.Inc-iND' )
		->and( $output )->toContain( 'Type: Music / Section: MP3' );
} );
