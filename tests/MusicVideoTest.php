<?php

use ReleaseParser\ReleaseParser;

test( 'MusicVideo #1 - Recorded on a live show with special date (like normal music live recording)', function () {
	$parser = new ReleaseParser( 'John_Mayer-Wild_Blue_(The_Late_Show_2021-09-23)-DDC-1080p-x264-2021-SRPx', 'mvid' );

	expect( $parser->get( 'title' ) )->toBe( 'John Mayer' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Wild Blue (The Late Show 2021-09-23)' )
		->and( $parser->get( 'group' ) )->toBe( 'SRPx' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '23.09.2021' )
		->and( $parser->get( 'source' ) )->toBe( 'DDC' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'type' ) )->toBe( 'MusicVideo' );
} );

test( 'MusicVideo #2 - Same as above, other date formatting', function () {
	$parser = new ReleaseParser( 'David_Guetta_ft_Nicki_Minaj_and_FloRida-Where_Them_Girls_At_(Americas_Got_Talent_08-31-11)-HDTV-720p-X264-2011-2LC', 'mvid' );

	expect( $parser->get( 'title' ) )->toBe( 'David Guetta ft. Nicki Minaj and FloRida' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Where Them Girls At (Americas Got Talent 08-31-11)' )
		->and( $parser->get( 'group' ) )->toBe( '2LC' )
		->and( $parser->get( 'year' ) )->toBe( 2011 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '31.08.2011' )
		->and( $parser->get( 'source' ) )->toBe( 'HDTV' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'type' ) )->toBe( 'MusicVideo' );
} );

test( 'MusicVideo #3 - Not a TV Show, Dont parse DAT as source', function () {
	$parser = new ReleaseParser( 'T-Pain_ft_Kehlani-I_Like_Dat_(Jimmy_Kimmel_Live_2021-06-09)-DDC-720p-x264-2021-SRPx', 'TV-HD-X264' );

	expect( $parser->get( 'title' ) )->toBe( 'T' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Pain ft. Kehlani-I Like Dat (Jimmy Kimmel Live 2021-06-09)' )
		->and( $parser->get( 'group' ) )->toBe( 'SRPx' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '09.06.2021' )
		->and( $parser->get( 'season' ) )->toBeNull()
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'DDC' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '720p' )
		->and( $parser->get( 'type' ) )->toBe( 'MusicVideo' )
		->and( $parser->get( 'section' ) )->toBe( 'MViD' );
} );

test( 'Music Blu-ray source takes precedence over the codec', function () {
	$parser = new ReleaseParser( 'An.Evening.With.Il.Divo.Live.In.Barcelona.2009.720p.MBluRay.x264-TREBLE' );

	expect( $parser->get( 'type' ) )->toBe( 'MusicVideo' )
		->and( $parser->get( 'section' ) )->toBe( 'MBLURAY' );
} );
