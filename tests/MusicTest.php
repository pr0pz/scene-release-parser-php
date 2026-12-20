<?php

use ReleaseParser\ReleaseParser;

test( 'Music #1', function () {
	$parser = new ReleaseParser( 'The.Dells.vs.The.Dramatics.LP-(1974)-diss', 'MP3' );

	expect( $parser->get( 'title' ) )->toBe( 'The Dells vs. The Dramatics LP' )
		->and( $parser->get( 'group' ) )->toBe( 'diss' )
		->and( $parser->get( 'year' ) )->toBe( 1974 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #2', function () {
	$parser = new ReleaseParser( 'Zenhiser.Prophet.5.FX.WAV-SONiTUS', '0day' );

	expect( $parser->get( 'title' ) )->toBe( 'Zenhiser Prophet 5 FX' )
		->and( $parser->get( 'group' ) )->toBe( 'SONiTUS' )
		->and( $parser->get( 'format' ) )->toBe( 'WAV' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #3', function () {
	$parser = new ReleaseParser( 'Victoria_feat._Sledge-Wanna_Be_(More_Than_Your_Lover)-(DRR-20-1_CD-M)-CDM-FLAC-1998-WRE', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Victoria feat. Sledge' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Wanna Be (More Than Your Lover)' )
		->and( $parser->get( 'group' ) )->toBe( 'WRE' )
		->and( $parser->get( 'year' ) )->toBe( 1998 )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi CD' )
		->and( $parser->get( 'format' ) )->toBe( 'FLAC' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #4 - Web single', function () {
	$parser = new ReleaseParser( 'Meschino_-_Romeo-SINGLE-WEB-IT-2023-UOVA', 'MP3' );

	expect( $parser->get( 'title' ) )->toBe( 'Meschino' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Romeo' )
		->and( $parser->get( 'group' ) )->toBe( 'UOVA' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'source' ) )->toBe( 'Web Single' )
		->and( $parser->get( 'language' ) )->toBe( [ 'it' => 'Italian' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #5 - Title with brackets and all lowercase', function () {
	$parser = new ReleaseParser( '(eiffel_65)-blue_cd_beryl-bpm', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( '(eiffel 65)' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'blue' )
		->and( $parser->get( 'group' ) )->toBe( 'bpm' )
		->and( $parser->get( 'source' ) )->toBe( 'CD' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #6 - More complex title', function () {
	$parser = new ReleaseParser( 'Velarde_x_Luque_x_Vitti_feat_Giovanna_-_Serious_Emotions_2k21_(2nd_Remixes_Pack)-(GR670)-WEB-2021-ZzZz', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Velarde x Luque x Vitti feat. Giovanna' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Serious Emotions 2k21 (2nd Remixes Pack)' )
		->and( $parser->get( 'group' ) )->toBe( 'ZzZz' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #7 - More complex title', function () {
	$parser = new ReleaseParser( 'Metallica-the_memory_remains_2-1997-ccmp3d', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Metallica' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'the memory remains 2' )
		->and( $parser->get( 'group' ) )->toBe( 'ccmp3d' )
		->and( $parser->get( 'year' ) )->toBe( 1997 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #8 - Special date parsing', function () {
	$parser = new ReleaseParser( 'Statik-Drum_and_Bass_Classic_Mix-9th_January_2001-sour', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Statik' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Drum and Bass Classic Mix' )
		->and( $parser->get( 'group' ) )->toBe( 'sour' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '09.01.2001' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #9 - Music with venue and date', function () {
	$parser = new ReleaseParser( 'Kraftwerk_-_Live_in_Melbourne_(Australia_29.01.2003)-2CD-Bootleg-2003-BFHMP3', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Kraftwerk' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Live in Melbourne (Australia 29 01 2003)' )
		->and( $parser->get( 'group' ) )->toBe( 'BFHMP3' )
		->and( $parser->get( 'year' ) )->toBe( 2003 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '29.01.2003' )
		->and( $parser->get( 'source' ) )->toBe( 'Bootleg' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #10 - Dont parse source from extra title', function () {
	$parser = new ReleaseParser( 'Gilles_Peterson--BBC_Radio_6_Music-DVBS-08-05-2023-OMA', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Gilles Peterson' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'BBC Radio 6 Music' )
		->and( $parser->get( 'group' ) )->toBe( 'OMA' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '08.05.2023' )
		->and( $parser->get( 'source' ) )->toBe( 'DVB' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #11 - Dont parse flag from extra title', function () {
	$parser = new ReleaseParser( 'Vicetone_-_The_World_Has_A_Heartbeat_(Incl._Extended_Mix)-(30022913)-WEB-2023-JUSTiFY_iNT', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Vicetone' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'The World Has A Heartbeat (Incl. Extended Mix)' )
		->and( $parser->get( 'group' ) )->toBe( 'JUSTiFY_iNT' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'flags' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #12 - Dont parse source from extra title', function () {
	$parser = new ReleaseParser( 'Victoria_feat._Sledge-Wanna_Be_(More_Than_Your_Lover)-(DRR-20-1_CD-M)-CDM-FLAC-1998-WRE', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Victoria feat. Sledge' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Wanna Be (More Than Your Lover)' )
		->and( $parser->get( 'group' ) )->toBe( 'WRE' )
		->and( $parser->get( 'year' ) )->toBe( 1998 )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi CD' )
		->and( $parser->get( 'format' ) )->toBe( 'FLAC' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #13 - Try to exclude catalogue stuff', function () {
	$parser = new ReleaseParser( 'VA-The_Collapse_Of_Future_Vol_10_Part_1-TCOF10P1-WEB-2023-WAV', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Various' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'The Collapse Of Future Vol. 10 Part 1' )
		->and( $parser->get( 'group' ) )->toBe( 'WAV' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #14 - Falsely parsing Pal as resolution', function () {
	$parser = new ReleaseParser( 'Your_Pal_Bill-Plight_Of_The_Living_Dead-WEB-2017-SDRL', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Your Pal Bill' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Plight Of The Living Dead' )
		->and( $parser->get( 'group' ) )->toBe( 'SDRL' )
		->and( $parser->get( 'year' ) )->toBe( 2017 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'resolution' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #15 - Multiple years in rls name', function () {
	$parser = new ReleaseParser( 'Sub_Dub-EPs_-_Original_Masters_1993-95-2001-CHR', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Sub Dub' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'EPs - Original Masters 1993-95' )
		->and( $parser->get( 'group' ) )->toBe( 'CHR' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'date' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );
