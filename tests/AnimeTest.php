<?php

use ReleaseParser\ReleaseParser;

test( 'Anime #1', function () {
	$parser = new ReleaseParser( 'Bastard.Episode4.Dubbed.OAV.DVDRip.XviD-DVDiSO', 'XVID' );

	expect( $parser->get( 'title' ) )->toBe( 'Bastard' )
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->hasAttribute( [ 'Anime', 'ova' ], 'flags' ) )->toBeTrue()
		->and( $parser->get( 'group' ) )->toBe( 'DVDiSO' )
		->and( $parser->get( 'episode' ) )->toBe( 4 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dubbed', 'OVA' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'type' ) )->toBe( 'Anime' );
} );

test( 'Anime #2', function () {
	$parser = new ReleaseParser( 'Kurokos.Basketball.2nd.Season.NG-shuu.Specials.E06.German.Subbed.2014.ANiME.BDRiP.x264-STARS', 'anime' );

	expect( $parser->get( 'title' ) )->toBe( 'Kurokos Basketball 2nd Season NG-shuu Specials' )
		->and( $parser->get( 'group' ) )->toBe( 'STARS' )
		->and( $parser->get( 'year' ) )->toBe( 2014 )
		->and( $parser->get( 'episode' ) )->toBe( 6 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Anime', 'Subbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'BDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Anime' );
} );

test( 'Anime #3', function () {
	$parser = new ReleaseParser( 'Pokemon.23.Der.Film.Geheimnisse.des.Dschungels.German.2020.ANiME.DL.EAC3D.1080p.BluRay.x264-STARS', 'anime' );

	expect( $parser->get( 'title' ) )->toBe( 'Pokemon 23 Der Film Geheimnisse des Dschungels' )
		->and( $parser->get( 'group' ) )->toBe( 'STARS' )
		->and( $parser->get( 'year' ) )->toBe( 2020 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Anime' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( 'EAC3D' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Anime' );
} );

test( 'Anime #4 - Some rare flags and source', function () {
	$parser = new ReleaseParser( 'Romance.Is.In.The.Flash.Of.The.Sword.II.EP01.FANSUBFRENCH.HENTAi.RAWRiP.XViD-Lolicon', 'subs' );

	expect( $parser->get( 'title' ) )->toBe( 'Romance Is In The Flash Of The Sword II' )
		->and( $parser->get( 'group' ) )->toBe( 'Lolicon' )
		->and( $parser->get( 'episode' ) )->toBe( 1 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Hentai', 'Subbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'RAWRiP' )
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'type' ) )->toBe( 'Anime' );
} );

test( 'Anime #5 - Extra title example', function () {
	$parser = new ReleaseParser( 'Spy.x.Family.E04.Elterngespraech.an.der.Eliteschule.German.2022.ANiME.DL.BDRiP.x264-STARS', 'anime' );

	expect( $parser->get( 'title' ) )->toBe( 'Spy x Family' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Elterngespraech an der Eliteschule' )
		->and( $parser->get( 'group' ) )->toBe( 'STARS' )
		->and( $parser->get( 'year' ) )->toBe( 2022 )
		->and( $parser->get( 'episode' ) )->toBe( 4 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Anime' ] )
		->and( $parser->get( 'source' ) )->toBe( 'BDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Anime' );
} );
