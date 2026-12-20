<?php

use ReleaseParser\ReleaseParser;

test( 'Abook #1 - Title + title_extra + episode number (F04)', function () {
	$parser = new ReleaseParser( 'Otfried_Preussler_-_Der_Hotzenplotz_Geht_Um-F04-(Audiobook)-DE-2001-S8', 'Abook' );

	expect( $parser->get( 'title' ) )->toBe( 'Otfried Preussler' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Der Hotzenplotz Geht Um' )
		->and( $parser->get( 'group' ) )->toBe( 'S8' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'episode' ) )->toBe( 4 )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'ABook' );
} );

test( 'Abook #2 - Simple named abook', function () {
	$parser = new ReleaseParser( 'York-2CD-ABOOK-DE-2001-sUppLeX', 'abook' );

	expect( $parser->get( 'title' ) )->toBe( 'York' )
		->and( $parser->get( 'group' ) )->toBe( 'sUppLeX' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'source' ) )->toBe( 'CD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'ABook' );
} );

test( 'Abook #3 - Other version of episode number (Folge 212)', function () {
	$parser = new ReleaseParser( 'Die_Drei_Fragezeichen--Folge_212_und_der_weisse_Leopard-AUDIOBOOK-WEB-DE-2021-OMA', 'abook' );

	expect( $parser->get( 'title' ) )->toBe( 'Die Drei Fragezeichen' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'und der weisse Leopard' )
		->and( $parser->get( 'group' ) )->toBe( 'OMA' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'episode' ) )->toBe( 212 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'ABook' );
} );

test( 'Abook #4', function () {
	$parser = new ReleaseParser( 'Perry_Rhodan-SE_117_Duell_Der_Erbfeinde-ABOOK-DE-MP3CD-2021-FLUiD', 'abook' );

	expect( $parser->get( 'title' ) )->toBe( 'Perry Rhodan' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Duell Der Erbfeinde' )
		->and( $parser->get( 'group' ) )->toBe( 'FLUiD' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'episode' ) )->toBe( 117 )
		->and( $parser->get( 'source' ) )->toBe( 'MP3 CD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'ABook' );
} );

test( 'Abook #5', function () {
	$parser = new ReleaseParser( 'Jan_Tenner_Der_Neue_Superheld-F20_Rueckkehr_Ins_Reich_Der_Azzarus-Audiobook-DE-2021-VOiCE', 'abook' );

	expect( $parser->get( 'title' ) )->toBe( 'Jan Tenner Der Neue Superheld' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Rueckkehr Ins Reich Der Azzarus' )
		->and( $parser->get( 'group' ) )->toBe( 'VOiCE' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'episode' ) )->toBe( 20 )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'ABook' );
} );
