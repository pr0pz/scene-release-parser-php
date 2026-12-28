<?php

use ReleaseParser\ReleaseParser;

test( 'Music #1', function () {
	$parser = new ReleaseParser( 'The.Dells.vs.The.Dramatics.LP-(1974)-diss', 'MP3' );

	expect( $parser->get( 'title' ) )->toBe( 'The Dells vs. The Dramatics LP' )
		->and( $parser->get( 'group' ) )->toBe( 'diss' )
		->and( $parser->get( 'year' ) )->toBe( 1974 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'An artist sharing a course provider name stays music without a course tag', function () {
	$parser = new ReleaseParser( 'Truefire-Locked_Your_Love-(TFP086)-WEB-2020-KLIN', 'MP3-WEB' );

	expect( $parser->get( 'title' ) )->toBe( 'Truefire' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' );
} );

test( 'Music #2', function () {
	$parser = new ReleaseParser( 'Zenhiser.Prophet.5.FX.WAV-SONiTUS', '0day' );

	expect( $parser->get( 'title' ) )->toBe( 'Zenhiser Prophet 5 FX' )
		->and( $parser->get( 'group' ) )->toBe( 'SONiTUS' )
		->and( $parser->get( 'format' ) )->toBe( 'WAV' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3' );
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
	$parser = new ReleaseParser( 'Meschino_-_Romeo-SINGLE-WEB-IT-2023-UOVA', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Meschino' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Romeo' )
		->and( $parser->get( 'group' ) )->toBe( 'UOVA' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'source' ) )->toBe( 'Web Single' )
		->and( $parser->get( 'language' ) )->toBe( [ 'it' => 'Italian' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3-WEB' );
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
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #16 - Numeric title resembling audio channels', function () {
	$parser = new ReleaseParser( 'Saft-3-2-1-(1999)-AMOK' );

	expect( $parser->get( 'title' ) )->toBe( 'Saft' )
		->and( $parser->get( 'title_extra' ) )->toBe( '3-2-1' )
		->and( $parser->get( 'year' ) )->toBe( 1999 )
		->and( $parser->get( 'audio' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #17 - Short concert date before venue', function () {
	$parser = new ReleaseParser( 'Liz_Phair-02-12-99_Portland_Maine-1999-REV' );

	expect( $parser->get( 'title' ) )->toBe( 'Liz Phair' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Portland Maine' )
		->and( $parser->get( 'year' ) )->toBe( 1999 )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '12.02.1999' )
		->and( $parser->hasAttribute( '1999', 'date' ) )->toBeFalse()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #18 - Language code inside artist name', function () {
	$parser = new ReleaseParser( 'Eloy_de_Jong_-_Auf_das_Leben_-_fertig_-_los-PROPER-WEB-DE-2020-CARDiNALS' );

	expect( $parser->get( 'title' ) )->toBe( 'Eloy de Jong' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Auf das Leben - fertig - los' )
		->and( $parser->get( 'year' ) )->toBe( 2020 )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #19 - Release year repeated in compilation title', function () {
	$parser = new ReleaseParser( 'VA-Summer_2023_(Best_Of_Inception)-(INCCOMP9)-WEB-2023-JUSTiFY_iNT' );

	expect( $parser->get( 'title' ) )->toBe( 'Various' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Summer 2023 (Best Of Inception)' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'source' ) )->toBe( 'WEB' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #20 - Episode number in radio show title', function () {
	$parser = new ReleaseParser( 'Shingo_Nakamura_-_House_of_Chill__Summer_of_Shingo_Ep_2-SAT-07-21-2023-TALiON' );

	expect( $parser->get( 'title' ) )->toBe( 'Shingo Nakamura' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'House of Chill Summer of Shingo Ep 2' )
		->and( $parser->get( 'year' ) )->toBe( 2023 )
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'SAT' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '21.07.2023' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #21 - Numeric artist name', function () {
	$parser = new ReleaseParser( '11-5-The_Overdose-2000-RNS' );

	expect( $parser->get( 'title' ) )->toBe( '11-5' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'The Overdose' )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #22 - Multiple hyphens in artist name', function () {
	$parser = new ReleaseParser( 'Capone-N-Noreaga-Bang_Bang_(Cd_Single)-2000-EGO' );

	expect( $parser->get( 'title' ) )->toBe( 'Capone-N-Noreaga' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Bang Bang' )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'source' ) )->toBe( 'CD Single' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #23 - Hyphenated artist and catalogue number', function () {
	$parser = new ReleaseParser( 'Cert18-Klute-Fear_Of_People-CERT18CD009-2000-sour' );

	expect( $parser->get( 'title' ) )->toBe( 'Cert18-Klute' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Fear Of People' )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #24 - Explicit separator after hyphenated artist', function () {
	$parser = new ReleaseParser( 'E-Rotic_-_Dont_Make_Me_Wet-CDM-2000-CMG' );

	expect( $parser->get( 'title' ) )->toBe( 'E-Rotic' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Dont Make Me Wet' )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #25 - Hyphens in both artist and title', function () {
	$parser = new ReleaseParser( 'G-Spot-Melo-G-PROMO-2000-wAx' );

	expect( $parser->get( 'title' ) )->toBe( 'G-Spot' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Melo-G' )
		->and( $parser->get( 'source' ) )->toBeNull()
		->and( $parser->get( 'flags' ) )->toBe( [ 'Promo' ] )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #26 - Hyphenated artist and vinyl size', function () {
	$parser = new ReleaseParser( 'KRS-One-One_More_Shot_12_Inch-1998-FTD' );

	expect( $parser->get( 'title' ) )->toBe( 'KRS-One' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'One More Shot' )
		->and( $parser->get( 'year' ) )->toBe( 1998 )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi Single' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3-ViNYL' );
} );

test( 'Music #27 - Hyphenated artist and subtitle', function () {
	$parser = new ReleaseParser( 'Ice-T-Greatest_Hits-The_Evidence-2000-KSi' );

	expect( $parser->get( 'title' ) )->toBe( 'Ice-T' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Greatest Hits-The Evidence' )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #31 - Promo single after track name', function () {
	$parser = new ReleaseParser( 'T-Boz-My_Getaway_PROMO_single-2000-RNS' );

	expect( $parser->get( 'title' ) )->toBe( 'T-Boz' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'My Getaway' )
		->and( $parser->get( 'source' ) )->toBe( 'CD Single' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Promo' ] )
		->and( $parser->get( 'year' ) )->toBe( 2000 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #32 - Single word artist and track', function () {
	$parser = new ReleaseParser( 'Troop-Mayday-1998-CHR' );

	expect( $parser->get( 'title' ) )->toBe( 'Troop' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Mayday' )
		->and( $parser->get( 'year' ) )->toBe( 1998 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #34 - Invalid short concert date', function () {
	$parser = new ReleaseParser( 'Band-02-30-01_Portland_Maine-2001-REV' );

	expect( $parser->get( 'title' ) )->toBe( 'Band' )
		->and( $parser->get( 'title_extra' ) )->toBe( '02-30-01 Portland Maine' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'date' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #35 - Hyphenated artist before a title starting with a number', function () {
	$parser = new ReleaseParser( 'KRS-One-1_Shot-2001-REV' );

	expect( $parser->get( 'title' ) )->toBe( 'KRS-One' )
		->and( $parser->get( 'title_extra' ) )->toBe( '1 Shot' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #36 - Day first before venue', function () {
	$parser = new ReleaseParser( 'Less_Than_Jake-19-02-98_Villanova_PA-1998-gF', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Less Than Jake' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Villanova PA' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '19.02.1998' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #38 - Short date before featured artists', function () {
	$parser = new ReleaseParser( 'Tracklist_Show-19-12-02_Feat_Dj_Jos_And_Dj_Crossover-Live-2002-BLA', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Tracklist Show' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Feat. Dj Jos And Dj Crossover-Live' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '19.12.2002' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #39 - Hyphen before venue', function () {
	$parser = new ReleaseParser( 'Piebald-08-27-99-Seattle-1999-rH', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Piebald' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Seattle' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '27.08.1999' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #40 - Short date with explicit artist separator', function () {
	$parser = new ReleaseParser( 'Alien_Ant_Farm_-_10-20-01-New_Orleans_LA-2001-PMS', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Alien Ant Farm' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'New Orleans LA' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '20.10.2001' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #41 - Dotted date before show name', function () {
	$parser = new ReleaseParser( 'Cold_-_10.31.01_HBO_Reverb_Electric_Factory-2001-TWCMP3', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Cold' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'HBO Reverb Electric Factory' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '31.10.2001' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #42 - Year first with two zeroes', function () {
	$parser = new ReleaseParser( 'Metallica_-_00.01.10-Tallica_2000-2CD-2000-REV', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Metallica' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Tallica 2000' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '10.01.2000' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #44 - Four-digit year before location', function () {
	$parser = new ReleaseParser( 'Pearl_Jam-2000-05-30_London_England-2000-REV', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Pearl Jam' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'London England' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '30.05.2000' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #45 - Year last with two zeroes', function () {
	$parser = new ReleaseParser( 'Dredg-01-15-00_San_Jose_CA-Bootleg-2000-PMS', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Dredg' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'San Jose CA' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '15.01.2000' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #46 - Broadcast date before source', function () {
	$parser = new ReleaseParser( 'Sappo_-_The_M1X_Show_on_1Xtra-09-10-2004-DAB-XTC', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Sappo' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'The M1X Show on 1Xtra' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '09.10.2004' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #47 - Audio specifications are not a date', function () {
	$parser = new ReleaseParser( 'Pink_Floyd-Live_At_Knebworth_1990-24-44-WEB-FLAC-2021-OBZEN', 'flac-web' );

	expect( $parser->get( 'title' ) )->toBe( 'Pink Floyd' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Live At Knebworth 1990-24-44' )
		->and( $parser->get( 'date' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'FLAC-WEB' );
} );

test( 'Music #48 - Date between show name and station', function () {
	$parser = new ReleaseParser( 'The_New_Pornographers-Live_From_The_Triple_Door-08-23-05_KEXP-2005-NuHS', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'The New Pornographers' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Live From The Triple Door - KEXP' )
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '23.08.2005' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #49 - Short date immediately before the release year', function () {
	$parser = new ReleaseParser( 'Band-02-12-99-1999-REV', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Band' )
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '12.02.1999' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Music #50 - Limited edition after a single-word title', function () {
	$parser = new ReleaseParser( 'Vioflesh-Melancolia-Limited_Edition-CD-2026-FWYH', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Vioflesh' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Melancolia' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Limited' ] )
		->and( $parser->get( 'source' ) )->toBe( 'CD' );
} );

test( 'Music #51 - Language separated by underscores before source', function () {
	$parser = new ReleaseParser( 'Blof-Mooie_dag_NL_CDM-2002-3G', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Blof' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Mooie dag' )
		->and( $parser->get( 'language' ) )->toBe( [ 'nl' => 'Dutch' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi CD' );
} );

test( 'Music #52 - Language separated by dots before year', function () {
	$parser = new ReleaseParser( 'VA-Jahrescharts.73.DE.2007-OCC', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Various' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Jahrescharts 73' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'year' ) )->toBe( 2007 );
} );

test( 'Music #53 - Leading zero in a short year without a separate release year', function () {
	$parser = new ReleaseParser( 'Coast_to_CoastAM_06-03-05_PodCast-K00L', 'mp3' );

	expect( $parser->get( 'date' ) )->toBeInstanceOf( DateTime::class )
		->and( $parser->get( 'date' )->format( 'd.m.Y' ) )->toBe( '05.03.2006' )
		->and( $parser->get( 'year' ) )->toBe( '2006' );
} );

test( 'Music #54 - Promo with mixed separators before a maxi CD', function () {
	$release = 'E-Type--Back_2_Life-Promo_CDM-2011-WUS';
	$parser = new ReleaseParser( $release, 'mp3' );

	expect( $parser->get( 'release' ) )->toBe( $release )
		->and( $parser->get( 'title' ) )->toBe( 'E-Type' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Back 2 Life' )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi CD' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Promo' ] );
} );

test( 'Music #55 - Promo vinyl single followed by format and year', function () {
	$parser = new ReleaseParser( 'Band-Track-Promo_VLS-FLAC-2000-GRP', 'flac' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Track' )
		->and( $parser->get( 'source' ) )->toBe( 'VLS' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Promo' ] )
		->and( $parser->get( 'format' ) )->toBe( 'FLAC' )
		->and( $parser->get( 'section' ) )->toBe( 'FLAC-ViNYL' );
} );

test( 'Music #56 - Bit depth between single and web', function () {
	$parser = new ReleaseParser( 'Ishimura-All_Flesh_Will_Rot-SINGLE-16BIT-WEB-FLAC-2026-VEXED', 'flac-web' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'All Flesh Will Rot' )
		->and( $parser->get( 'source' ) )->toBe( 'Web Single' )
		->and( $parser->get( 'audio' ) )->toBe( '16BIT' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'Music #57 - Promo web single takes precedence over CD single', function () {
	$parser = new ReleaseParser( 'Band-Track-Promo_Single-WEB-2024-GRP', 'mp3' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Track' )
		->and( $parser->get( 'source' ) )->toBe( 'Web Single' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Promo' ] );
} );

test( 'Music #58 - Maxi single keeps its source before the year', function () {
	$parser = new ReleaseParser( 'Band-Track-MAXI_SINGLE-2000-GRP', 'mp3' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Track' )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi CD' );
} );

test( 'Music #59 - French language code before the year', function () {
	$parser = new ReleaseParser( 'Laylow-Intense-FR-2026-SO', 'mp3' );

	expect( $parser->get( 'language' ) )->toBe( [ 'fr' => 'French' ] )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Intense' );
} );

test( 'Music #60 - Catalogue number starting with digits', function () {
	$parser = new ReleaseParser( 'Island_Blue-Underwolves-12PFAX5-2000-sour', 'mp3' );

	expect( $parser->get( 'title' ) )->toBe( 'Island Blue' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Underwolves' );
} );

test( 'Music #61 - Special edition joined to the soundtrack flag', function () {
	$parser = new ReleaseParser( 'Bill_Conti-Wrongfully_Accused-OST_Special_Edition-CD-FLAC-2011-CALiFLAC', 'flac' );

	expect( $parser->get( 'flags' ) )->toBe( [ 'OST', 'Special Edition' ] )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Wrongfully Accused' );
} );

test( 'Music #62 - Deluxe edition after the language code', function () {
	$parser = new ReleaseParser( 'Any_Second-Suende_Mensch-DE-Deluxe_Edition-2CD-2018-FWYH', 'mp3' );

	expect( $parser->get( 'flags' ) )->toBe( [ 'Deluxe Edition' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Suende Mensch' );
} );

test( 'Music #63 - Deluxe edition followed by a reissue flag', function () {
	$parser = new ReleaseParser( 'Schoolz_Of_Thought-Think_Fast_The_Orientation-DELUXE_EDITION_REISSUE-CD-FLAC-2026-AUDiOFiLE', 'flac' );

	expect( $parser->get( 'flags' ) )->toBe( [ 'Deluxe Edition', 'Reissue' ] )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Think Fast The Orientation' );
} );

test( 'Music #64 - Four-digit day leaves the date unset', function () {
	$parser = new ReleaseParser( 'Artist-Title-0001-01-2020-GRP' );

	expect( $parser->get( 'date' ) )->toBeNull()
		->and( $parser->get( 'year' ) )->toBe( 2020 )
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Trainer in an artist name keeps the music classification', function () {
	$parser = new ReleaseParser( 'Tom_Trainer_-_Promising_Future-(NS031)-WEB-2023-ZzZz', 'MP3-WEB' );

	expect( $parser->get( 'title' ) )->toBe( 'Tom Trainer' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3-WEB' );
} );

test( 'Vinyl pressing size is cleared from TV fields', function () {
	$parser = new ReleaseParser( 'Brixton-E-Techno-De-(HOLZ-077)-2x12-Vinyl-2004-OXD', 'TV-ViNYL' );

	expect( $parser->get( 'source' ) )->toBe( 'Vinyl' )
		->and( $parser->get( 'season' ) )->toBeNull()
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3-ViNYL' );
} );

test( 'FLAC pressing with an explicit inch tag identifies the vinyl source', function () {
	$parser = new ReleaseParser( 'Boris-Absolutego-REISSUE_REMASTERED-2x12_INCH_VINYL-FLAC-2020-FiXIE', 'TV' );

	expect( $parser->get( 'source' ) )->toBe( 'Vinyl' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'FLAC-ViNYL' );
} );

test( 'Pocket at the end of a track name stays in the title', function () {
	$parser = new ReleaseParser( 'Jordan_Weiss-In_The_Pocket-2008-C4' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'In The Pocket' )
		->and( $parser->get( 'device' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Music' );
} );

test( 'Vinyl uses the album label', function () {
	$parser = new ReleaseParser( 'Vengaboys_-_Kiss-Vinyl-1999-NBD', 'MP3-ViNYL' );

	expect( $parser->get( 'source' ) )->toBe( 'Vinyl' )
		->and( (string) $parser )->toContain( 'Album: Kiss' );
} );

test( 'Music #65 - Maxi Singles in the album title before a CD source', function () {
	$parser = new ReleaseParser( 'VA-Maxi_Singles_80_Vol_2-4CD-2008-TWCMP3', 'MP3' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Maxi Singles 80 Vol. 2' )
		->and( $parser->get( 'source' ) )->toBe( 'CD' );
} );

test( 'Music #66 - Standalone Maxi inside a collection title', function () {
	$parser = new ReleaseParser( 'Mike_Mareen-The_Maxi_Singles_Collection-2009-BFHMP3', 'MP3' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'The Maxi Singles Collection' )
		->and( $parser->get( 'source' ) )->toBeNull();
} );

test( 'Music #67 - Palomino in the title does not imply a PAL DVD', function () {
	$parser = new ReleaseParser( 'Jerry_Lee_Lewis-The_Complete_Palomino_Club_Recordings-2CD-FLAC-1989-FLACME', 'FLAC' );

	expect( $parser->get( 'format' ) )->toBe( 'FLAC' );
} );

test( 'Music - Country code at the end of the artist name', function () {
	$parser = new ReleaseParser( 'Runaways_UK-Progress-2000-CMS', 'MP3' );

	expect( $parser->get( 'title' ) )->toBe( 'Runaways UK' )
		->and( $parser->get( 'country' ) )->toBeNull();
} );

test( 'Music #68 - XXX as an album title before the source and year', function () {
	$parser = new ReleaseParser( 'Danny_Brown-XXX-CD-FLAC-2011-THEVOiD', 'FLAC' );

	expect( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'XXX' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'Music #69 - XXX Radio in the show name', function () {
	$parser = new ReleaseParser( 'Mau_P_-_XXX_Radio-SAT-05-13-2024-TALiON', 'MP3' );

	expect( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'XXX Radio' )
		->and( $parser->get( 'flags' ) )->toBeNull();
} );

test( 'Ringtone flag takes precedence over the music type', function () {
	$parser = new ReleaseParser( 'projekt.pandora.dTV.3gp.mp4_RTone-AJF', 'RiNGTONES' );

	expect( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'RiNGTONES' );
} );

test( 'Tape source after a title that ends in Tape', function () {
	$parser = new ReleaseParser( 'Z_Dog_And_A.K._-_Solo_Tape-TAPE-1994-GENERiC', 'PRE' );

	expect( $parser->get( 'source' ) )->toBe( 'Tape' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3' )
		->and( $parser->get( 'title' ) )->toBe( 'Z Dog And A K' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Solo Tape' );
} );

test( 'An abbreviation inside a word leaves the word intact', function () {
	$parser = new ReleaseParser( 'VA_-_Voll_Bingo_Vol._4-2001-MOD', 'PRE' );

	expect( $parser->get( 'title_extra' ) )->toBe( 'Voll Bingo Vol. 4' );
} );

test( 'A vinyl track after the artist is not a group', function () {
	$parser = new ReleaseParser( '(diver_and_ace)-mental_thing__sakin_and_friends_mix_vinyl_bf' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'mental thing sakin and friends mix' )
		->and( $parser->get( 'source' ) )->toBe( 'Vinyl' )
		->and( $parser->get( 'type' ) )->toBe( 'Music' )
		->and( $parser->get( 'section' ) )->toBe( 'MP3-ViNYL' );
} );

test( 'A groupless vinyl mix keeps the promo flag out of the track title', function () {
	$parser = new ReleaseParser( '(s_attack)-in_my_house__gordon_bleu_mix_promo_vinyl_bf', 'MP3-ViNYL' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'in my house gordon bleu mix' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Promo' ] );
} );

test( 'A rejected vinyl suffix replaces the previous release group', function () {
	$parser = new ReleaseParser( 'Casino.Inc-iND', 'MP3' );
	expect( $parser->get( 'group' ) )->toBe( 'iND' )
		->and( $parser->hasValidGroup() )->toBeTrue();

	$parser->parse( '(paganini_traxx)-release_yourself__universal_mix_vinyl_bf', 'MP3-ViNYL' );
	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->hasValidGroup() )->toBeFalse()
		->and( $parser->get( 'title_extra' ) )->toBe( 'release yourself universal mix' );
} );

test( 'A five-part group candidate is rejected at exactly 20 characters', function () {
	$parser = new ReleaseParser( 'VA-DJ_D-2_Birds_with_1_Stone', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A dotted track title after the artist keeps the final MP3 format', function () {
	$parser = new ReleaseParser( 'Vollbluthustler.-.LMADP.Leben.Mal.Auf.Drogen.Plan.VBR.MP3', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'title' ) )->toBe( 'Vollbluthustler' )
		->and( $parser->get( 'format' ) )->toBe( 'MP3' );
} );

test( 'A leading underscore invalidates the whole group', function () {
	$parser = new ReleaseParser( 'David_Bowie_-_Low_(1977)_-_MTM', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A trailing underscore invalidates the whole group', function () {
	$parser = new ReleaseParser( 'DJ_Stefan_Egger_-_Afro_Raduno-(9006022010325)-WEB-2020-ZzZz_', 'MP3-WEB' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'Underscores at both ends do not make a valid group', function () {
	$parser = new ReleaseParser( 'Eric_Mouquet_(Deep_Forest)_-_Chillout_Sundays_', 'PRE' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'Square brackets can enclose the entire group', function () {
	$parser = new ReleaseParser( 'Snoop.Dogg-Dogg.Music-(Bootleg)-2010-[NoFS]', 'PRE' );

	expect( $parser->get( 'group' ) )->toBe( '[NoFS]' );
} );

test( 'A parenthesized suffix is not a group', function () {
	$parser = new ReleaseParser( 'saber.tiger-eternal.loop-2001-(py)', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'The (eMission) group separates the track title from the artist', function () {
	$parser = new ReleaseParser( 'Adam_Beyer_-_Protechtion-(eMission)', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( '(eMission)' )
		->and( $parser->get( 'title' ) )->toBe( 'Adam Beyer' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Protechtion' );
} );

test( 'The VINYL suffix is part of the full (eMission)_VINYL group', function () {
	$parser = new ReleaseParser( 'Planet_B.E.N_-_TNT__ep_1999-(eMission)_VINYL', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( '(eMission)_VINYL' )
		->and( $parser->get( 'source' ) )->toBe( 'EP' );
} );

test( 'A track ending in (eMission) needs a separate group delimiter', function () {
	$parser = new ReleaseParser( 'Keoki_-_Altered_Ego-Trip_(eMission)', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->hasValidGroup() )->toBeFalse();
} );

test( 'The (NmE) group follows a CD Maxi source', function () {
	$parser = new ReleaseParser( 'Whigfield_-_Be_My_Baby-CD_Maxi-(NmE)', 'MP3' );

	expect( $parser->get( 'group' ) )->toBe( '(NmE)' )
		->and( $parser->get( 'source' ) )->toBe( 'Maxi CD' );
} );
