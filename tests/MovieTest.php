<?php

use ReleaseParser\ReleaseParser;

test( 'A month in a WEB movie title and the release year do not imply TV', function () {
	$parser = new ReleaseParser( 'Goodbye.June.2025.POLISH.WEB.H264-FLAME', 'X264' );

	expect( $parser->get( 'title' ) )->toBe( 'Goodbye June' )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'X264' );
} );

test( 'Movies #1', function () {
	$parser = new ReleaseParser( 'Harry.Potter.und.die.Kammer.des.Schreckens.TS.Line.Dubbed.German.INTERNAL.VCD.CD2.REPACK-TGSC', 'Apps' );

	expect( $parser->get( 'title' ) )->toBe( 'Harry Potter und die Kammer des Schreckens' )
		->and( $parser->get( 'group' ) )->toBe( 'TGSC' )
		->and( $parser->get( 'disc' ) )->toBe( 2 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Internal', 'Line dubbed', 'Repack' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Telesync' )
		->and( $parser->get( 'format' ) )->toBe( 'VCD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'VCD' );
} );

test( 'Movies #2', function () {
	$parser = new ReleaseParser( 'Sweet.Home.Alabama.SCREENER.Line.Dubbed.German.VCD-TGSC', 'Screener' );

	expect( $parser->get( 'title' ) )->toBe( 'Sweet Home Alabama' )
		->and( $parser->get( 'group' ) )->toBe( 'TGSC' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Line dubbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Screener' )
		->and( $parser->get( 'format' ) )->toBe( 'VCD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #3', function () {
	$parser = new ReleaseParser( 'Die.Bourne.Verschwoerung.German.2004.INTERNAL.No.Bock.uff.Proper.READ.NFO.AC3.Dubbed.DL.DVDR-Cinemaniacs', 'DVDR' );

	expect( $parser->get( 'title' ) )->toBe( 'Die Bourne Verschwoerung' )
		->and( $parser->get( 'group' ) )->toBe( 'Cinemaniacs' )
		->and( $parser->get( 'year' ) )->toBe( 2004 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dubbed', 'Internal', 'Proper', 'READNFO' ] )
		->and( $parser->get( 'format' ) )->toBe( 'DVDR' )
		->and( $parser->get( 'audio' ) )->toBe( 'AC3' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #4', function () {
	$parser = new ReleaseParser( 'Gegen.den.Strom.2018.German.AC3D.DL.1080p.BluRay.x264-SAVASTANOS', 'X264' );

	expect( $parser->get( 'title' ) )->toBe( 'Gegen den Strom' )
		->and( $parser->get( 'group' ) )->toBe( 'SAVASTANOS' )
		->and( $parser->get( 'year' ) )->toBe( 2018 )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( 'AC3D' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'X264-HD' );
} );

test( 'Movies #5 - Version in name: falsely parsing a version', function () {
	$parser = new ReleaseParser( 'Burial.Ground.The.Nights.Of.Terror.1981.DUBBED.GRINDHOUSE.VERSION.1080P.BLURAY.X264-WATCHABLE', 'X264' );

	expect( $parser->get( 'title' ) )->toBe( 'Burial Ground The Nights Of Terror' )
		->and( $parser->get( 'group' ) )->toBe( 'WATCHABLE' )
		->and( $parser->get( 'year' ) )->toBe( 1981 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dubbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'version' ) )->toBeNull()
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #6', function () {
	$parser = new ReleaseParser( 'Batman.v.Superman.Dawn.of.Justice.2016.IMAX.German.DL.TrueHD.Atmos.DUBBED.2160p.UHD.BluRay.x265-GSG9', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Batman v Superman Dawn of Justice' )
		->and( $parser->get( 'group' ) )->toBe( 'GSG9' )
		->and( $parser->get( 'year' ) )->toBe( 2016 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dubbed', 'IMAX' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'x265' )
		->and( $parser->get( 'resolution' ) )->toBe( '2160p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'Dolby Atmos', 'Dolby trueHD' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #7 - lots of flags', function () {
	$parser = new ReleaseParser( 'Wonder.Woman.1984.2020.IMAX.German.UHDBD.2160p.DV.HDR10.HEVC.TrueHD.DL.Remux-pmHD', '0DAY' );

	expect( $parser->get( 'title' ) )->toBe( 'Wonder Woman 1984' )
		->and( $parser->get( 'group' ) )->toBe( 'pmHD' )
		->and( $parser->get( 'year' ) )->toBe( 2020 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dolby Vision', 'HDR10', 'IMAX', 'Remux' ] )
		->and( $parser->get( 'source' ) )->toBe( 'UHDBD' )
		->and( $parser->get( 'format' ) )->toBe( 'HEVC' )
		->and( $parser->get( 'resolution' ) )->toBe( '2160p' )
		->and( $parser->get( 'audio' ) )->toBe( 'Dolby trueHD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'X265-HD' );
} );

test( 'Movies #8 - Multiple Audio', function () {
	$parser = new ReleaseParser( 'Cloudy.With.A.Chance.Of.Meatballs.2009.NORDIC.DTS-HD.DTS.AC3.NORDICSUBS.1080p.BluRay.x264-TUSAHD', 'X264' );

	expect( $parser->get( 'title' ) )->toBe( 'Cloudy With A Chance Of Meatballs' )
		->and( $parser->get( 'group' ) )->toBe( 'TUSAHD' )
		->and( $parser->get( 'year' ) )->toBe( 2009 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Subbed' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'AC3', 'DTS', 'DTS-HD' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'nordic' => 'Nordic' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #9 - P2P lots of stuff', function () {
	$parser = new ReleaseParser( 'Angel.Heart.1987.German.DTSMAD.5.1.DL.2160p.UHD.BluRay.HDR.DV.HEVC.Remux-HDSource', 'BluRay' );

	expect( $parser->get( 'title' ) )->toBe( 'Angel Heart' )
		->and( $parser->get( 'group' ) )->toBe( 'HDSource' )
		->and( $parser->get( 'year' ) )->toBe( 1987 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Dolby Vision', 'HDR', 'Remux' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'HEVC' )
		->and( $parser->get( 'resolution' ) )->toBe( '2160p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'DTS-HD MA', '5.1' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #10 - Multiple lang codes', function () {
	$parser = new ReleaseParser( 'Animals.United.2010.Audiopack.Dk.No.Fi.DVDRip.XviD-DiGiCo', 'XVID' );

	expect( $parser->get( 'title' ) )->toBe( 'Animals United' )
		->and( $parser->get( 'group' ) )->toBe( 'DiGiCo' )
		->and( $parser->get( 'year' ) )->toBe( 2010 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Audiopack' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'language' ) )->toBe( [ 'dk' => 'Danish', 'fi' => 'Finnish', 'no' => 'Norwegian' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #11 - No group at the end', function () {
	$parser = new ReleaseParser( 'Intruders.Die.Aliens.Sind.Unter.Uns.1992.Uncut.German.AC3.DVDRiP.XviD', 'x265' );

	expect( $parser->get( 'title' ) )->toBe( 'Intruders Die Aliens Sind Unter Uns' )
		->and( $parser->get( 'group' ) )->toBe( 'NOGRP' )
		->and( $parser->get( 'year' ) )->toBe( 1992 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'Uncut' ] )
		->and( $parser->get( 'source' ) )->toBe( 'DVDRip' )
		->and( $parser->get( 'format' ) )->toBe( 'XViD' )
		->and( $parser->get( 'audio' ) )->toBe( 'AC3' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #12 - Flags in title, dont parse episode', function () {
	$parser = new ReleaseParser( 'Der.Herr.Der.Ringe.Die.Gefaehrten.SPECIAL.EXTENDED.EDITION.2001.German.DL.1080p.BluRay.AVC.READ.NFO.PROPER-AVCBD', 'BLURAY-AVC' );

	expect( $parser->get( 'title' ) )->toBe( 'Der Herr Der Ringe Die Gefaehrten' )
		->and( $parser->get( 'group' ) )->toBe( 'AVCBD' )
		->and( $parser->get( 'year' ) )->toBe( 2001 )
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'flags' ) )->toBe( [ 'Extended', 'Proper', 'READNFO', 'Special Edition' ] )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'AVC' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'language' ) )->toBe( [ 'de' => 'German', 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'BLURAY-AVC' );
} );

test( 'Movies #13 - Special char in title', function () {
	$parser = new ReleaseParser( 'Hansel.&.Gretel.Witch.Hunters..2013.DiRFiX.NTSC.MULTi.DVDR-FUTiL', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Hansel & Gretel Witch Hunters' )
		->and( $parser->get( 'group' ) )->toBe( 'FUTiL' )
		->and( $parser->get( 'year' ) )->toBe( 2013 )
		->and( $parser->get( 'flags' ) )->toBe( [ 'DIRFiX' ] )
		->and( $parser->get( 'format' ) )->toBe( 'DVDR' )
		->and( $parser->get( 'resolution' ) )->toBe( 'NTSC' )
		->and( $parser->get( 'language' ) )->toBe( [ 'multi' => 'Multilingual' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'DVDR' );
} );

test( 'Movies #14 - Don\'t falsely parse season', function () {
	$parser = new ReleaseParser( 'V.H.S.94.2021.BluRay.1080p.DTS-HD.MA.5.1.AVC-GROUPNAME', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'V H S 94' )
		->and( $parser->get( 'group' ) )->toBe( 'GROUPNAME' )
		->and( $parser->get( 'year' ) )->toBe( 2021 )
		->and( $parser->get( 'season' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'AVC' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'DTS-HD MA', '5.1' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #15 - Don\'t falsely parse movie as tv show + special group chars', function () {
	$parser = new ReleaseParser( 'Pay.the.Ghost.2015.1080p.HULU.WEB-DL.DDP.5.1.H.264-PiRaTeS[TGx]', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Pay the Ghost' )
		->and( $parser->get( 'group' ) )->toBe( 'PiRaTeS[TGx]' )
		->and( $parser->get( 'year' ) )->toBe( 2015 )
		->and( $parser->get( 'season' ) )->toBeNull()
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'source' ) )->toBe( 'Hulu' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'Dolby Digital Plus', '5.1' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'MOViES-HD' );
} );

test( 'Movies #16 - Hyphenated movie title mistaken for a music video (issue #13)', function () {
	$parser = new ReleaseParser( 'Spider-Man.3.2007.1080p.BluRay.DDP.5.1.x264-GROUP', 'PRE' );

	expect( $parser->get( 'title' ) )->toBe( 'Spider-Man 3' )
		->and( $parser->get( 'title_extra' ) )->toBeNull()
		->and( $parser->get( 'group' ) )->toBe( 'GROUP' )
		->and( $parser->get( 'year' ) )->toBe( 2007 )
		->and( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBe( 'x264' )
		->and( $parser->get( 'resolution' ) )->toBe( '1080p' )
		->and( $parser->get( 'audio' ) )->toBe( [ 'Dolby Digital Plus', '5.1' ] )
		->and( $parser->get( 'type' ) )->toBe( 'Movie' );
} );

test( 'Movies #17 - PAL COMPLETE before another flag', function () {
	$parser = new ReleaseParser( 'Last.Orders.2001.PAL.COMPLETE.LiMiTED-PWRDVDR', 'DVDR' );

	expect( $parser->get( 'format' ) )->toBe( 'DVDR' );
} );

test( 'Movies #18 - DVD format joined to PAL', function () {
	$parser = new ReleaseParser( 'James.Bond.007.Casino.Royale.2006.DE.3DISC.GERMAN.DL.COMPLETE.PALDVD9-iNRi', 'DVDR' );

	expect( $parser->get( 'format' ) )->toBe( 'DVDR' );
} );

test( 'Movies #19 - Fee in the title is not an episode number', function () {
	$parser = new ReleaseParser( 'Finders.Fee.2001.PAL.COMPLETE.DVDR-T4MDVD', 'DVDR' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'episode' ) )->toBeNull()
		->and( $parser->get( 'title' ) )->toBe( 'Finders Fee' );
} );

test( 'Subpack without a video format or HD resolution', function () {
	$parser = new ReleaseParser( '007.Die.Another.Day.DVDRip.SUBPACK-FIXRUS' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'SUBPACK' );
} );

test( 'Trailer flag takes precedence over SVCD', function () {
	$parser = new ReleaseParser( 'Hollywood.Homicide.TRAiLER.SVCD-KEBAB' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'TRAiLER' );
} );

test( 'A movie year after F1 does not identify a race', function () {
	$parser = new ReleaseParser( 'F1.2025.German.DL.2160p.UHD.BluRay.x265-VoV', 'X265-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'X265-HD' );
} );

test( 'A bare Blu-ray source keeps its disc section', function () {
	$parser = new ReleaseParser( 'Toast.2010.BDr-TRUEDEF', 'PRE' );

	expect( $parser->get( 'source' ) )->toBe( 'Bluray' )
		->and( $parser->get( 'format' ) )->toBeNull()
		->and( $parser->get( 'section' ) )->toBe( 'BLURAY' );
} );

test( 'Norwegian is detected once PDTV identifies the HR flag', function () {
	$parser = new ReleaseParser( 'Trondheimsreisen.2019.NORWEGiAN.HR.PDTV.x264-SKRiTT', 'TV-X264' );

	expect( $parser->get( 'source' ) )->toBe( 'PDTV' )
		->and( $parser->get( 'flags' ) )->toBe( [ 'HR' ] )
		->and( $parser->get( 'language' ) )->toBe( [ 'no' => 'Norwegian' ] );
} );

test( 'A lone separator is not a group', function () {
	$parser = new ReleaseParser( 'The.Interpreter.PAL.NL.DVDr-.', 'DVDR' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A group with an unmatched closing bracket is rejected', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-RELiABLE]', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

// Synthetic bracket variants of the release above. No matching suffixes found in PreDB.
test( 'A group with an unmatched opening bracket is rejected', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-[RELiABLE', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A group with reversed brackets is rejected', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-RELiABLE]TGx[', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A group with two bracket pairs is rejected', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-[RELiABLE][TGx]', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A group with nested brackets is rejected', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-RELiABLE[[TGx]]', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A group with an empty bracket pair is rejected', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-RELiABLE[]', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'A bracketed group needs at least one letter or digit', function () {
	$parser = new ReleaseParser( 'The.Equalizer.BDRiP.LD.GERMAN.x264-[._]', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'NOGRP' );
} );

test( 'WATCHi(N)T preserves parentheses inside the group name', function () {
	$parser = new ReleaseParser( 'Delicatessen.1991.GERMAN.DVDRIP.X264-WATCHi(N)T', 'X264' );

	expect( $parser->get( 'group' ) )->toBe( 'WATCHi(N)T' )
		->and( $parser->hasValidGroup() )->toBeTrue();
} );

test( 'An Olympic history film keeps its movie section', function () {
	$parser = new ReleaseParser( 'The.Olympic.Games.as.They.Were.Practiced.in.Ancient.Greece.1924.720p.BluRay.x264-SUMMERX', 'X264-HD' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'X264-HD' )
		->and( $parser->get( 'title' ) )->toBe( 'The Olympic Games as They Were Practiced in Ancient Greece' );
} );

test( 'A documentary tag takes precedence over a SPORTS fallback', function () {
	$parser = new ReleaseParser( 'WWE.C.04.Give.Miss.2006.Bootleg.DVDRip.2007.DOKU-SAW', 'SPORTS' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'DOCU' );
} );

test( 'A World Cup documentary keeps its title after the tournament year', function () {
	$parser = new ReleaseParser( 'FIFA.World.Cup.2014.-.Road.to.Maracana.German.DOKU.WS.BDRiP.x264-TV4A', 'SPORTS' );

	expect( $parser->get( 'type' ) )->toBe( 'Movie' )
		->and( $parser->get( 'section' ) )->toBe( 'DOCU' )
		->and( $parser->get( 'title' ) )->toBe( 'FIFA World Cup' )
		->and( $parser->get( 'title_extra' ) )->toBe( 'Road to Maracana' );
} );
