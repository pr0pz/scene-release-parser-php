<?php
namespace ReleaseParser;

require_once __DIR__ . '/ReleaseParser.php';

/**
 * This is the main test file.
 * This are hand selected, at some point 'more complex' releases that need to pass the test.
 *
 * @package ReleaseParser
 * @author Wellington Estevo
 * @version 1.6.2
 */

global $r;
$r = new ReleaseParser();

$tests = [

	// Game
	[
		'title' => 'Game #1',
		'data' => [
			'release' => 'Diablo_II_Resurrected_Update_v1.0.0.3_incl_Offline_Crack_NSW-VENOM',
			'section' => 'games'
		],
		'result' => 'Title: Diablo II Resurrected / Group: VENOM / Flags: Incl. Crack, Update / Device: Nintendo Switch / Version: 1.0.0.3 / Type: Game'
	],
	[
		'title' => 'Game #2 - SImple with device',
		'data' => [
			'release' => 'Madshot_NSW-VENOM',
			'section' => 'games'
		],
		'result' => 'Title: Madshot / Group: VENOM / Device: Nintendo Switch / Type: Game'
	],
	[
		'title' => 'Game #3 - Console disc',
		'data' => [
			'release' => 'NFL_Madden_2007_USA_BLUERAY_PS3-PARADOX',
			'section' => 'PS3'
		],
		'result' => 'Title: NFL Madden 2007 / Group: PARADOX / Year: 2007 / Source: Console Disc / Device: Playstation 3 / Language: English / Type: Game'
	],
	[
		'title' => 'Game #4',
		'data' => [
			'release' => 'Super_Smash_Bros_Brawl_DVD5_PAL_VC_SMD_Wii-WiiLeet',
			'section' => 'Wii'
		],
		'result' => 'Title: Super Smash Bros Brawl / Group: WiiLeet / Disc: 5 / Format: DVDR / Resolution: PAL / Device: Nintendo WII / Type: Game'
	],

	// Apps
	[
		'title' => 'Apps #1',
		'data' => [
			'release' => 'RSP.OGG.Vorbis.Player.OCX.v2.5.0-Lz0',
			'section' => 'Apps'
		],
		'result' => 'Title: RSP OGG Vorbis Player OCX / Group: Lz0 / Version: 2.5.0 / Type: App'
	],
	[
		'title' => 'Apps #2',
		'data' => [
			'release' => 'ActiveState.Visual.Python.for.VS.2003.v1.8.1.2082.WinNT2K.Incl.Keygenerator-TMG',
			'section' => 'Games'
		],
		'result' => 'Title: ActiveState Visual Python for VS 2003 / Group: TMG / Year: 2003 / Flags: KEYGEN / Os: Windows / Version: 1.8.1.2082 / Type: App'
	],
	[
		'title' => 'Apps #3',
		'data' => [
			'release' => 'Aviano.Update.v1.03-ANOMALY',
			'section' => '0day'
		],
		'result' => 'Title: Aviano / Group: ANOMALY / Flags: Update / Version: 1.03 / Type: Game'
	],
	[
		'title' => 'Apps #4',
		'data' => [
			'release' => 'QUIZWARE.PRACTICE.TESTS.FOR.COMPUTER.ASSOCIATES.CERTIFICATIONS.V4.84-JGT',
			'section' => 'ebook'
		],
		'result' => 'Title: Quizware Practice Tests For Computer Associates Certifications / Group: JGT / Version: 4.84 / Type: App'
	],
	[
		'title' => 'Apps #5 - Movie Source and Audio in rls name',
		'data' => [
			'release' => 'SurCode.DVD.Professional.DTS.Encoder.v1.0.21.Retail-iNTENSiON',
			'section' => 'Apps'
		],
		'result' => 'Title: SurCode DVD Professional DTS Encoder / Group: iNTENSiON / Flags: Retail / Version: 1.0.21 / Type: App'
	],
	[
		'title' => 'Apps #6 - OS in rls name',
		'data' => [
			'release' => 'Schweighofer.Win1A.Lohn.v23.10.4.0.German.WinALL.Incl.Keygen-BLiZZARD',
			'section' => 'Apps'
		],
		'result' => 'Title: Schweighofer Win1A Lohn / Group: BLiZZARD / Flags: KEYGEN / Os: Windows / Version: 23.10.4.0 / Language: German / Type: App'
	],
	[
		'title' => 'Apps #7 - Remove OS from rls name',
		'data' => [
			'release' => 'Broforce.Forever.MacOS-I_KnoW',
			'section' => 'Pre'
		],
		'result' => 'Title: Broforce Forever / Group: I_KnoW / Os: macOS / Type: Game'
	],
	[
		'title' => 'Apps #8 - Symbian App - dont falsely parse episode and season',
		'data' => [
			'release' => 'PocketTorch.AquaCalendar.V1.v1.2.N3650.NGAGE.SX1.S60.SymbianOS.READ.NFO.Cracked-aSxPDA',
			'section' => 'NGAGE'
		],
		'result' => 'Title: PocketTorch AquaCalendar / Group: aSxPDA / Flags: Cracked, READNFO / Device: Nokia N-Gage / Os: Symbian / Version: 1.v1 / Type: App'
	],
	[
		'title' => 'Apps #9 - Win stuff',
		'data' => [
			'release' => 'TweakNow.PowerPack.2003.Professional.v1.2.Win.98.ME.2K.XP.RETAIL-iPA',
			'section' => 'APPS'
		],
		'result' => 'Title: TweakNow PowerPack 2003 Professional / Group: iPA / Year: 2003 / Flags: Retail / Os: Windows / Version: 1.2 / Type: App'
	],

	// Bookware
	[
		'title' => 'Bookware #1',
		'data' => [
			'release' => 'PluralSight.Microsoft.Azure.Network.Engineer-secure.And.Monitor.Networks.Bookware-KNiSO',
			'section' => '0day'
		],
		'result' => 'Title: Microsoft Azure Network Engineer-secure And Monitor Networks / Group: KNiSO / Source: PluralSight / Type: Bookware'
	],
	[
		'title' => 'Bookware #2 - With language',
		'data' => [
			'release' => 'UDEMY.Desarrollando.el.Sistema.SysCarteleria.v2.Visual.FoxPro.SPANISH.BOOKWARE-iLEARN',
			'section' => 'PRE'
		],
		'result' => 'Title: Desarrollando el Sistema SysCarteleria v2 Visual FoxPro / Group: iLEARN / Source: Udemy / Language: Spanish / Type: Bookware'
	],
	[
		'title' => 'Bookware #3 - With version (update)',
		'data' => [
			'release' => 'PluralSight.Angular.Getting.Started.UPDATED.20220706.Bookware-KNiSO',
			'section' => 'PRE'
		],
		'result' => 'Title: Angular Getting Started / Group: KNiSO / Source: PluralSight / Version: 20220706 / Type: Bookware'
	],

	// Movies (usually a lot of flags for testing)
	[
		'title' => 'Movies #1',
		'data' => [
			'release' => 'Harry.Potter.und.die.Kammer.des.Schreckens.TS.Line.Dubbed.German.INTERNAL.VCD.CD2.REPACK-TGSC',
			'section' => 'Apps'
		],
		'result' => 'Title: Harry Potter und die Kammer des Schreckens / Group: TGSC / Disc: 2 / Flags: Internal, Line dubbed, Repack / Source: Telesync / Format: VCD / Language: German / Type: Movie'
	],
	[
		'title' => 'Movies #2',
		'data' => [
			'release' => 'Sweet.Home.Alabama.SCREENER.Line.Dubbed.German.VCD-TGSC',
			'section' => 'Screener'
		],
		'result' => 'Title: Sweet Home Alabama / Group: TGSC / Flags: Line dubbed / Source: Screener / Format: VCD / Language: German / Type: Movie'
	],
	[
		'title' => 'Movies #3',
		'data' => [
			'release' => 'Die.Bourne.Verschwoerung.German.2004.INTERNAL.No.Bock.uff.Proper.READ.NFO.AC3.Dubbed.DL.DVDR-Cinemaniacs',
			'section' => 'DVDR'
		],
		'result' => 'Title: Die Bourne Verschwoerung / Group: Cinemaniacs / Year: 2004 / Flags: Dubbed, Internal, Proper, READNFO / Format: DVDR / Audio: AC3 / Language: German, Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #4',
		'data' => [
			'release' => 'Gegen.den.Strom.2018.German.AC3D.DL.1080p.BluRay.x264-SAVASTANOS',
			'section' => 'X264'
		],
		'result' => 'Title: Gegen den Strom / Group: SAVASTANOS / Year: 2018 / Source: Bluray / Format: x264 / Resolution: 1080p / Audio: AC3D / Language: German, Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #5 - Version in name: falsely parsing a version',
		'data' => [
			'release' => 'Burial.Ground.The.Nights.Of.Terror.1981.DUBBED.GRINDHOUSE.VERSION.1080P.BLURAY.X264-WATCHABLE',
			'section' => 'X264'
		],
		'result' => 'Title: Burial Ground The Nights Of Terror / Group: WATCHABLE / Year: 1981 / Flags: Dubbed / Source: Bluray / Format: x264 / Resolution: 1080p / Type: Movie'
	],
	[
		'title' => 'Movies #6',
		'data' => [
			'release' => 'Batman.v.Superman.Dawn.of.Justice.2016.IMAX.German.DL.TrueHD.Atmos.DUBBED.2160p.UHD.BluRay.x265-GSG9',
			'section' => 'PRE'
		],
		'result' => 'Title: Batman v Superman Dawn of Justice / Group: GSG9 / Year: 2016 / Flags: Dubbed, IMAX / Source: Bluray / Format: x265 / Resolution: 2160p / Audio: Dolby Atmos, Dolby trueHD / Language: German, Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #7 - lots of flags',
		'data' => [
			'release' => 'Wonder.Woman.1984.2020.IMAX.German.UHDBD.2160p.DV.HDR10.HEVC.TrueHD.DL.Remux-pmHD',
			'section' => '0DAY'
		],
		'result' => 'Title: Wonder Woman 1984 / Group: pmHD / Year: 2020 / Flags: Dolby Vision, HDR10, IMAX, Remux / Source: UHDBD / Format: HEVC / Resolution: 2160p / Audio: Dolby trueHD / Language: German, Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #8 - Multiple Audio',
		'data' => [
			'release' => 'Cloudy.With.A.Chance.Of.Meatballs.2009.NORDIC.DTS-HD.DTS.AC3.NORDICSUBS.1080p.BluRay.x264-TUSAHD',
			'section' => 'X264'
		],
		'result' => 'Title: Cloudy With A Chance Of Meatballs / Group: TUSAHD / Year: 2009 / Flags: Subbed / Source: Bluray / Format: x264 / Resolution: 1080p / Audio: AC3, DTS, DTS-HD / Language: Nordic / Type: Movie'
	],
	[
		'title' => 'Movies #9 - P2P lots of stuff',
		'data' => [
			'release' => 'Angel.Heart.1987.German.DTSMAD.5.1.DL.2160p.UHD.BluRay.HDR.DV.HEVC.Remux-HDSource',
			'section' => 'BLuray'
		],
		'result' => 'Title: Angel Heart / Group: HDSource / Year: 1987 / Flags: Dolby Vision, HDR, Remux / Source: Bluray / Format: HEVC / Resolution: 2160p / Audio: DTS-HD MA, 5.1 / Language: German, Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #10 - Multiple lang codes',
		'data' => [
			'release' => 'Animals.United.2010.Audiopack.Dk.No.Fi.DVDRip.XviD-DiGiCo',
			'section' => 'XViD'
		],
		'result' => 'Title: Animals United / Group: DiGiCo / Year: 2010 / Flags: Audiopack / Source: DVDRip / Format: XViD / Language: Danish, Finnish, Norwegian / Type: Movie'
	],
	[
		'title' => 'Movies #11 - No group at the end',
		'data' => [
			'release' => 'Intruders.Die.Aliens.Sind.Unter.Uns.1992.Uncut.German.AC3.DVDRiP.XviD',
			'section' => 'x265'
		],
		'result' => 'Title: Intruders Die Aliens Sind Unter Uns / Group: NOGRP / Year: 1992 / Flags: Uncut / Source: DVDRip / Format: XViD / Audio: AC3 / Language: German / Type: Movie'
	],
	[
		'title' => 'Movies #12 - Flags in title, dont parse episode',
		'data' => [
			'release' => 'Der.Herr.Der.Ringe.Die.Gefaehrten.SPECIAL.EXTENDED.EDITION.2001.German.DL.1080p.BluRay.AVC.READ.NFO.PROPER-AVCBD',
			'section' => 'BLURAY-AVC'
		],
		'result' => 'Title: Der Herr Der Ringe Die Gefaehrten / Group: AVCBD / Year: 2001 / Flags: Extended, Proper, READNFO, Special Edition / Source: Bluray / Format: AVC / Resolution: 1080p / Language: German, Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #13 - Special char in title',
		'data' => [
			'release' => 'Hansel.&.Gretel.Witch.Hunters..2013.DiRFiX.NTSC.MULTi.DVDR-FUTiL',
			'section' => 'PRE'
		],
		'result' => 'Title: Hansel & Gretel Witch Hunters / Group: FUTiL / Year: 2013 / Flags: DIRFiX / Format: DVDR / Resolution: NTSC / Language: Multilingual / Type: Movie'
	],
	[
		'title' => 'Movies #14 - Don\'t falsely parse season',
		'data' => [
			'release' => 'V.H.S.94.2021.BluRay.1080p.DTS-HD.MA.5.1.AVC-GROUPNAME',
			'section' => 'PRE'
		],
		'result' => 'Title: V H S 94 / Group: GROUPNAME / Year: 2021 / Source: Bluray / Format: AVC / Resolution: 1080p / Audio: DTS-HD MA, 5.1 / Type: Movie'
	],
	[
		'title' => 'Movies #15 - Don\'t falsely parse movie as tv show + special group chars',
		'data' => [
			'release' => 'Pay.the.Ghost.2015.1080p.HULU.WEB-DL.DDP.5.1.H.264-PiRaTeS[TGx]',
			'section' => 'PRE'
		],
		'result' => 'Title: Pay the Ghost / Group: PiRaTeS[TGx] / Year: 2015 / Source: Hulu / Resolution: 1080p / Audio: Dolby Digital Plus, 5.1 / Type: Movie'
	],
	[
		'title' => 'Movies #16 - Hyphenated movie title mistaken for a music video (issue #13)',
		'data' => [
			'release' => 'Spider-Man.3.2007.1080p.BluRay.DDP.5.1.x264-GROUP',
			'section' => 'PRE'
		],
		'result' => 'Title: Spider-Man 3 / Group: GROUP / Year: 2007 / Source: Bluray / Format: x264 / Resolution: 1080p / Audio: Dolby Digital Plus, 5.1 / Type: Movie'
	],

	// TV
	[
		'title' => 'TV #1 - Multiple episodes: 01-02',
		'data' => [
			'release' => 'Full.Metal.Panic.Eps.01-02.INTERNAL.SVCD.DVDrip.DUBBED.DIRFIX-USAnime',
			'section' => 'SVCD'
		],
		'result' => 'Title: Full Metal Panic / Group: USAnime / Episode: 01-02 / Flags: DIRFiX, Dubbed, Internal / Source: DVDRip / Format: SVCD / Type: TV'
	],
	[
		'title' => 'TV #2 - Special season + episode pattern: S2.E07',
		'data' => [
			'release' => '24.Twenty.Four.S2.E07.German.DVDRiP.Line.Dubbed.SVCD-SOF',
			'section' => 'SVCD'
		],
		'result' => 'Title: 24 Twenty Four / Group: SOF / Season: 2 / Episode: 7 / Flags: Line dubbed / Source: DVDRip / Format: SVCD / Language: German / Type: TV'
	],
	[
		'title' => 'TV #3 - Lots of numbers in title',
		'data' => [
			'release' => '24.S02E02.9.00.Uhr.bis.10.00.Uhr.German.DL.TV.Dubbed.DVDRip.SVCD.READ.NFO-c0nFuSed',
			'section' => 'TV'
		],
		'result' => 'Show: 24 / Title: 9 00 Uhr bis 10 00 Uhr / Group: c0nFuSed / Season: 2 / Episode: 2 / Flags: READNFO, TV Dubbed / Source: DVDRip / Format: SVCD / Language: German, Multilingual / Type: TV'
	],
	[
		'title' => 'TV #4',
		'data' => [
			'release' => 'Direct.Talk.S09E09.Mizutani.Yoshihiro.Relief.Beds.Made.of.Cardboard.1080p.HDTV.H264-DARKFLiX',
			'section' => 'tv'
		],
		'result' => 'Show: Direct Talk / Title: Mizutani Yoshihiro Relief Beds Made of Cardboard / Group: DARKFLiX / Season: 9 / Episode: 9 / Source: HDTV / Format: h264 / Resolution: 1080p / Type: TV'
	],
	[
		'title' => 'TV #5 - No episode title given',
		'data' => [
			'release' => 'Dark.Net.S01E06.DOC.SUBFRENCH.720p.WEBRip.x264-TiMELiNE',
			'section' => 'tv'
		],
		'result' => 'Title: Dark Net / Group: TiMELiNE / Season: 1 / Episode: 6 / Flags: Docu, Subbed / Source: WEB / Format: x264 / Resolution: 720p / Type: TV'
	],
	[
		'title' => 'TV #6 - Old season + episode pattern: 2x14',
		'data' => [
			'release' => 'The.X-Files.2x14.Die.Hand.Die.Verletzt.DVDRip.XviD.MultiDub-VeLVeT',
			'section' => 'tv'
		],
		'result' => 'Show: The X-Files / Title: Die Hand Die Verletzt / Group: VeLVeT / Season: 2 / Episode: 14 / Flags: Dubbed / Source: DVDRip / Format: XViD / Type: TV'
	],
	[
		'title' => 'TV #7 - Whole season without episode',
		'data' => [
			'release' => 'Riverdale.US.S05.PROPER.FRENCH.WEB.x264-STRINGERBELL',
			'section' => 'tv'
		],
		'result' => 'Title: Riverdale / Group: STRINGERBELL / Season: 5 / Flags: Proper / Source: WEB / Format: x264 / Language: French / Country: US / Type: TV'
	],
	[
		'title' => 'TV #8 - Episode is 0 (needs dirfix but works)',
		'data' => [
			'release' => '72.Cutest.Animals.S01E0.German.DL.Doku.1080p.WEB.x264-BiGiNT',
			'section' => 'tv'
		],
		'result' => 'Title: 72 Cutest Animals / Group: BiGiNT / Season: 1 / Episode: 0 / Flags: Docu / Source: WEB / Format: x264 / Resolution: 1080p / Language: German, Multilingual / Type: TV'
	],
	[
		'title' => 'TV #9 - P2P with multi Audio and no extra title',
		'data' => [
			'release' => 'Gilmore.Girls.S05E01.720p.WEB-DL.AAC2.0.H.264-tK',
			'section' => 'tv'
		],
		'result' => 'Title: Gilmore Girls / Group: tK / Season: 5 / Episode: 1 / Source: WEB / Format: h264 / Resolution: 720p / Audio: AAC, 2.0 / Type: TV'
	],
	[
		'title' => 'TV #10 - Year before Season + Episode',
		'data' => [
			'release' => 'Halo.2022.S01E06.POLISH.720p.WEB.H264-A4O',
			'section' => 'tv'
		],
		'result' => 'Title: Halo / Group: A4O / Year: 2022 / Season: 1 / Episode: 6 / Source: WEB / Format: h264 / Resolution: 720p / Language: Polish / Type: TV'
	],
	[
		'title' => 'TV #11 - Multiple lang in wrong format',
		'data' => [
			'release' => 'New.Amsterdam.2018.S02E13.In.the.Graveyard.1080p.AMZN.Webrip.x265.10bit.EAC3.5.1.JBENTTAoE',
			'section' => 'tv'
		],
		'result' => 'Show: New Amsterdam / Title: In the Graveyard / Group: NOGRP / Year: 2018 / Season: 2 / Episode: 13 / Source: Amazon / Format: x265 / Resolution: 1080p / Audio: 10BIT, EAC3, 5.1 / Type: TV'
	],
	[
		'title' => 'TV #12 - rls with comma',
		'data' => [
			'release' => 'New.Amsterdam.2018.S02E12.14.Years,.2.Months,.8.Days.1080p.AMZN.Webrip.x265.10bit.EAC3.5.1.JBENTTAoE',
			'section' => 'tv'
		],
		'result' => 'Show: New Amsterdam / Title: 14 Years 2 Months 8 Days / Group: NOGRP / Year: 2018 / Season: 2 / Episode: 12 / Source: Amazon / Format: x265 / Resolution: 1080p / Audio: 10BIT, EAC3, 5.1 / Type: TV'
	],
	[
		'title' => 'TV #13 - Complete Disc instead of episode',
		'data' => [
			'release' => 'Tulsa.King.S01D03.German.ML.COMPLETE.PAL.DVD9-NAiB',
			'section' => 'DVDR'
		],
		'result' => 'Title: Tulsa King / Group: NAiB / Season: 1 / Disc: 3 / Flags: Complete / Format: DVDR / Resolution: PAL / Language: German, Multilingual / Type: TV'
	],
	[
		'title' => 'TV #14 - Episode pattern at beginning of release name',
		'data' => [
			'release' => '4x4.Ule.ja.Umber.Autoga.Colombias.S01E09.EE.1080p.WEB.h264-EMX',
			'section' => 'PRE'
		],
		'result' => 'Title: 4x4 Ule ja Umber Autoga Colombias / Group: EMX / Season: 1 / Episode: 9 / Source: WEB / Format: h264 / Resolution: 1080p / Language: Estonian / Type: TV'
	],
	[
		'title' => 'TV #15 - Docu with episode',
		'data' => [
			'release' => 'Speer.Et.Hitler.L.Architecte.Du.Diable.E03.FINAL.DOC.FRENCH.PDTV.XViD-BAWLS',
			'section' => 'tv-xvid'
		],
		'result' => 'Title: Speer Et Hitler L Architecte Du Diable / Group: BAWLS / Episode: 3 / Flags: Docu, Final / Source: PDTV / Format: XViD / Language: French / Type: TV'
	],
	[
		'title' => 'TV #16 - French season and flags',
		'data' => [
			'release' => 'Friends.Saison5.Episode5-8.vo.subtitlefrench.DVDRIP.DivX-RoToTo',
			'section' => 'NDS'
		],
		'result' => 'Title: Friends / Group: RoToTo / Season: 5 / Episode: 5-8 / Flags: Subbed / Source: DVDRip / Format: DiVX / Type: TV'
	],
	[
		'title' => 'TV #17 - Multiple episodes: 01-02',
		'data' => [
			'release' => 'The.Last.Frontier.2025.S01E01-E02.1080p.WEB.H264-ETHEL',
			'section' => 'TV'
		],
		'result' => 'Title: The Last Frontier / Group: ETHEL / Year: 2025 / Season: 1 / Episode: 01-02 / Source: WEB / Format: h264 / Resolution: 1080p / Type: TV'
	],

	// TV Sports
	[
		'title' => 'TV Sports #1',
		'data' => [
			'release' => 'NFL.2021.09.26.49ers.Vs.Packers.1080p.WEB.h264-SPORTSNET',
			'section' => 'tv'
		],
		'result' => 'Name: NFL / Title: 49ers Vs. Packers / Group: SPORTSNET / Year: 2021 / Date: 26.09.2021 / Source: WEB / Format: h264 / Resolution: 1080p / Type: Sports'
	],
	[
		'title' => 'TV Sports #2',
		'data' => [
			'release' => 'Formula1.2021.Russian.Grand.Prix.Highlights.1080p.HDTV.H264-DARKSPORT',
			'section' => 'tv'
		],
		'result' => 'Name: Formula1 / Title: Russian Grand Prix Highlights / Group: DARKSPORT / Year: 2021 / Source: HDTV / Format: h264 / Resolution: 1080p / Type: Sports'
	],
	[
		'title' => 'TV Sports #3',
		'data' => [
			'release' => 'WWE.Friday.Night.Smackdown.2021-09-10.German.HDTVRiP.x264-SPORTY',
			'section' => 'tv'
		],
		'result' => 'Name: WWE Friday Night Smackdown / Group: SPORTY / Year: 2021 / Date: 10.09.2021 / Source: HDTV / Format: x264 / Language: German / Type: Sports'
	],
	[
		'title' => 'TV Sports #4 - Only year and no TV source',
		'data' => [
			'release' => 'Formula1.2023.Hungarian.Grand.Prix.Practice.Two.1080p.WEB.h264-VERUM',
			'section' => 'X264'
		],
		'result' => 'Name: Formula1 / Title: Hungarian Grand Prix Practice Two / Group: VERUM / Year: 2023 / Source: WEB / Format: h264 / Resolution: 1080p / Type: Sports'
	],
	[
		'title' => 'TV Sports #5 - False NEW flag',
		'data' => [
			'release' => 'MLB.2023.08.09.New.York.Yankees.vs.Chicago.White.Sox.720p.WEB.h264-SPORTSNET',
			'section' => 'TV-X264'
		],
		'result' => 'Name: MLB / Title: New York Yankees vs. Chicago White Sox / Group: SPORTSNET / Year: 2023 / Date: 09.08.2023 / Source: WEB / Format: h264 / Resolution: 720p / Type: Sports'
	],
	[
		'title' => 'TV Sports #6 - DTM',
		'data' => [
			'release' => 'DTM.2019.05.19.Zolder.2.Rennen.GERMAN.HDTVRiP.x264-SKYHD',
			'section' => 'TV-X264'
		],
		'result' => 'Name: DTM / Title: Zolder 2 Rennen / Group: SKYHD / Year: 2019 / Date: 19.05.2019 / Source: HDTV / Format: x264 / Language: German / Type: Sports'
	],
	[
		'title' => 'TV Sports #7 - PSV parsing',
		'data' => [
			'release' => 'UEFA.Champions.League.2026.10.13.RB.Leipzig.vs.PSV.720p.WEB.h264-ULTRAS',
			'section' => 'TV'
		],
		'result' => 'Name: UEFA Champions League / Title: RB Leipzig vs. PSV / Group: ULTRAS / Year: 2026 / Date: 13.10.2026 / Source: WEB / Format: h264 / Resolution: 720p / Type: Sports'
	],

	// Anime
	[
		'title' => 'Anime #1',
		'data' => [
			'release' => 'Bastard.Episode4.Dubbed.OAV.DVDRip.XviD-DVDiSO',
			'section' => 'XVID'
],
		'result' => 'Title: Bastard / Group: DVDiSO / Episode: 4 / Flags: Dubbed, OVA / Source: DVDRip / Format: XViD / Type: Anime'
	],
	[
		'title' => 'Anime #2',
		'data' => [
			'release' => 'Kurokos.Basketball.2nd.Season.NG-shuu.Specials.E06.German.Subbed.2014.ANiME.BDRiP.x264-STARS',
			'section' => 'anime'
		],
		'result' => 'Title: Kurokos Basketball 2nd Season NG-shuu Specials / Group: STARS / Year: 2014 / Episode: 6 / Flags: Anime, Subbed / Source: BDRip / Format: x264 / Language: German / Type: Anime'
	],
	[
		'title' => 'Anime #3',
		'data' => [
			'release' => 'Pokemon.23.Der.Film.Geheimnisse.des.Dschungels.German.2020.ANiME.DL.EAC3D.1080p.BluRay.x264-STARS',
			'section' => 'anime'
		],
		'result' => 'Title: Pokemon 23 Der Film Geheimnisse des Dschungels / Group: STARS / Year: 2020 / Flags: Anime / Source: Bluray / Format: x264 / Resolution: 1080p / Audio: EAC3D / Language: German, Multilingual / Type: Anime'
	],
	[
		'title' => 'Anime #4 - Some rare flags and source',
		'data' => [
			'release' => 'Romance.Is.In.The.Flash.Of.The.Sword.II.EP01.FANSUBFRENCH.HENTAi.RAWRiP.XViD-Lolicon',
			'section' => 'subs'
		],
		'result' => 'Title: Romance Is In The Flash Of The Sword II / Group: Lolicon / Episode: 1 / Flags: Hentai, Subbed / Source: RAWRiP / Format: XViD / Type: Anime'
	],
	[
		'title' => 'Anime #5 - Extra title example',
		'data' => [
			'release' => 'Spy.x.Family.E04.Elterngespraech.an.der.Eliteschule.German.2022.ANiME.DL.BDRiP.x264-STARS',
			'section' => 'ANiME'
		],
		'result' => 'Show: Spy x Family / Title: Elterngespraech an der Eliteschule / Group: STARS / Year: 2022 / Episode: 4 / Flags: Anime / Source: BDRip / Format: x264 / Language: German, Multilingual / Type: Anime'
	],


	// Music
	[
		'title' => 'Music #1',
		'data' => [
			'release' => 'The.Dells.vs.The.Dramatics.LP-(1974)-diss',
			'section' => 'MP3'
		],
		'result' => 'Title: The Dells vs. The Dramatics LP / Group: diss / Year: 1974 / Type: Music'
	],
	[
		'title' => 'Music #2',
		'data' => [
			'release' => 'Zenhiser.Prophet.5.FX.WAV-SONiTUS',
			'section' => '0day'
		],
		'result' => 'Title: Zenhiser Prophet 5 FX / Group: SONiTUS / Format: WAV / Type: Music'
	],
	[
		'title' => 'Music #3',
		'data' => [
			'release' => 'Victoria_feat._Sledge-Wanna_Be_(More_Than_Your_Lover)-(DRR-20-1_CD-M)-CDM-FLAC-1998-WRE',
			'section' => 'mp3'
		],
		'result' => 'Artist: Victoria feat. Sledge / Title: Wanna Be (More Than Your Lover) / Group: WRE / Year: 1998 / Source: Maxi CD / Format: FLAC / Type: Music'
	],
	[
		'title' => 'Music #4 - Web single',
		'data' => [
			'release' => 'Meschino_-_Romeo-SINGLE-WEB-IT-2023-UOVA',
			'section' => 'MP3'
		],
		'result' => 'Artist: Meschino / Song: Romeo / Group: UOVA / Year: 2023 / Source: Web Single / Language: Italian / Type: Music'
	],
	[
		'title' => 'Music #5 - Title with brackets and all lowercase',
		'data' => [
			'release' => '(eiffel_65)-blue_cd_beryl-bpm',
			'section' => 'mp3'
		],
		'result' => 'Artist: (eiffel 65) / Title: blue / Group: bpm / Source: CD / Type: Music'
	],
	[
		'title' => 'Music #6 - More complex title',
		'data' => [
			'release' => 'Velarde_x_Luque_x_Vitti_feat_Giovanna_-_Serious_Emotions_2k21_(2nd_Remixes_Pack)-(GR670)-WEB-2021-ZzZz',
			'section' => 'mp3'
		],
		'result' => 'Artist: Velarde x Luque x Vitti feat. Giovanna / Title: Serious Emotions 2k21 (2nd Remixes Pack) / Group: ZzZz / Year: 2021 / Source: WEB / Type: Music'
	],
	[
		'title' => 'Music #7 - More complex title',
		'data' => [
			'release' => 'Metallica-the_memory_remains_2-1997-ccmp3d',
			'section' => 'mp3'
		],
		'result' => 'Artist: Metallica / Title: the memory remains 2 / Group: ccmp3d / Year: 1997 / Type: Music'
	],
	[
		'title' => 'Music #8 - Special date parsing',
		'data' => [
			'release' => 'Statik-Drum_and_Bass_Classic_Mix-9th_January_2001-sour',
			'section' => 'mp3'
		],
		'result' => 'Artist: Statik / Title: Drum and Bass Classic Mix / Group: sour / Year: 2001 / Date: 09.01.2001 / Type: Music'
	],
	[
		'title' => 'Music #9 - Music with venue and date',
		'data' => [
			'release' => 'Kraftwerk_-_Live_in_Melbourne_(Australia_29.01.2003)-2CD-Bootleg-2003-BFHMP3',
			'section' => 'mp3'
		],
		'result' => 'Artist: Kraftwerk / Title: Live in Melbourne (Australia 29 01 2003) / Group: BFHMP3 / Year: 2003 / Date: 29.01.2003 / Source: Bootleg / Type: Music'
	],
	[
		'title' => 'Music #10 - Dont parse source from extra title',
		'data' => [
			'release' => 'Gilles_Peterson--BBC_Radio_6_Music-DVBS-08-05-2023-OMA',
			'section' => 'mp3'
		],
		'result' => 'Artist: Gilles Peterson / Title: BBC Radio 6 Music / Group: OMA / Year: 2023 / Date: 08.05.2023 / Source: DVB / Type: Music'
	],
	[
		'title' => 'Music #11 - Dont parse flag from extra title',
		'data' => [
			'release' => 'Vicetone_-_The_World_Has_A_Heartbeat_(Incl._Extended_Mix)-(30022913)-WEB-2023-JUSTiFY_iNT',
			'section' => 'mp3'
		],
		'result' => 'Artist: Vicetone / Title: The World Has A Heartbeat (Incl. Extended Mix) / Group: JUSTiFY_iNT / Year: 2023 / Source: WEB / Type: Music'
	],
	[
		'title' => 'Music #12 - Dont parse source from extra title',
		'data' => [
			'release' => 'Victoria_feat._Sledge-Wanna_Be_(More_Than_Your_Lover)-(DRR-20-1_CD-M)-CDM-FLAC-1998-WRE',
			'section' => 'mp3'
		],
		'result' => 'Artist: Victoria feat. Sledge / Title: Wanna Be (More Than Your Lover) / Group: WRE / Year: 1998 / Source: Maxi CD / Format: FLAC / Type: Music'
	],
	[
		'title' => 'Music #13 - Try to exclude catalogue stuff',
		'data' => [
			'release' => 'VA-The_Collapse_Of_Future_Vol_10_Part_1-TCOF10P1-WEB-2023-WAV',
			'section' => 'mp3'
		],
		'result' => 'Artist: Various / Title: The Collapse Of Future Vol. 10 Part 1 / Group: WAV / Year: 2023 / Source: WEB / Type: Music'
	],
	[
		'title' => 'Music #14 - Falsely parsing Pal as resolution',
		'data' => [
			'release' => 'Your_Pal_Bill-Plight_Of_The_Living_Dead-WEB-2017-SDRL',
			'section' => 'mp3'
		],
		'result' => 'Artist: Your Pal Bill / Title: Plight Of The Living Dead / Group: SDRL / Year: 2017 / Source: WEB / Type: Music'
	],
	[
		'title' => 'Music #15 - Multiple years in rls name',
		'data' => [
			'release' => 'Sub_Dub-EPs_-_Original_Masters_1993-95-2001-CHR',
			'section' => 'mp3'
		],
		'result' => 'Artist: Sub Dub / Title: EPs - Original Masters 1993-95 / Group: CHR / Year: 2001 / Type: Music'
	],

	// EBook
	[
		'title' => 'eBook #1 - Basic with title and title extra',
		'data' => [
			'release' => 'IDW.-.Witch.And.Wizard.Battle.For.Shadowland.2012.Hybrid.Comic.eBook-BitBook',
			'section' => 'ebook'
		],
		'result' => 'Author: IDW / Title: Witch And Wizard Battle For Shadowland / Group: BitBook / Year: 2012 / Flags: Comic / Format: Hybrid / Type: eBook'
	],
	[
		'title' => 'eBook #2 - Newspaper with date (09.28.2021) = 28.09.2021 (reformatted)',
		'data' => [
			'release' => 'La.Gazzetta.Dello.Sport.09.28.2021.iTALiAN.RETAiL.eBook-DiVER',
			'section' => 'ebook'
		],
		'result' => 'Title: La Gazzetta Dello Sport / Group: DiVER / Year: 2021 / Date: 28.09.2021 / Flags: Retail / Language: Italian / Type: eBook'
	],
	[
		'title' => 'eBook #3 - Magazine with monthname and year (September 20201)',
		'data' => [
			'release' => 'Scootering.September.2021.HYBRiD.MAGAZiNE.eBook-PAPERCLiPS',
			'section' => 'ebook'
		],
		'result' => 'Title: Scootering / Group: PAPERCLiPS / Year: 2021 / Date: 01.09.2021 / Flags: Magazine / Format: Hybrid / Type: eBook'
	],
	[
		'title' => 'eBook #4 - Comic with title, title_extra and issue number (No.04)',
		'data' => [
			'release' => 'Viper.Comics.-.Ichabod.Jones.Monster.Hunter.No.04.2012.Hybrid.Comic.eBook-BitBook',
			'section' => 'ebook'
		],
		'result' => 'Author: Viper Comics / Title: Ichabod Jones Monster Hunter / Group: BitBook / Year: 2012 / Issue: 4 / Flags: Comic / Format: Hybrid / Type: eBook'
	],
	[
		'title' => 'eBook #5 - Basic magazine with issue number (No.314)',
		'data' => [
			'release' => 'EDGE.No.314.2018.HYBRiD.MAGAZiNE.eBook-PAPERCLiPS',
			'section' => 'ebook'
		],
		'result' => 'Title: EDGE / Group: PAPERCLiPS / Year: 2018 / Issue: 314 / Flags: Magazine / Format: Hybrid / Type: eBook'
	],
	[
		'title' => 'eBook #6 - Other version of issue number (N119)',
		'data' => [
			'release' => 'Prog.N119.2021.RETAiL.MAGAZiNE.eBook-PRiNTER',
			'section' => 'ebook'
		],
		'result' => 'Title: Prog / Group: PRiNTER / Year: 2021 / Issue: 119 / Flags: Magazine, Retail / Type: eBook'
	],
	[
		'title' => 'eBook #7 - Other version of issue number (Band)',
		'data' => [
			'release' => 'Die.Enwor.Saga.Band.05.-.Das.Schwarze.Schiff.German.Ebook-Elements',
			'section' => 'ebook'
		],
		'result' => 'Author: Die Enwor Saga / Title: Das Schwarze Schiff / Group: Elements / Issue: 5 / Language: German / Type: eBook'
	],
	[
		'title' => 'eBook #8 - Other version of issue number (Issue)',
		'data' => [
			'release' => 'The.Amazing.Spiderman.Issue.501.January.2004.Comic.eBook-Dementia',
			'section' => 'ebook'
		],
		'result' => 'Title: The Amazing Spiderman / Group: Dementia / Year: 2004 / Date: 01.01.2004 / Issue: 501 / Flags: Comic / Type: eBook'
	],
	[
		'title' => 'eBook #9 - Other version of issue number',
		'data' => [
			'release' => 'Simpsons.Comics.Ausgabe.15.Januar.1998.German.Comic.eBook-HS',
			'section' => 'ebook'
		],
		'result' => 'Title: Simpsons Comics / Group: HS / Year: 1998 / Date: 01.01.1998 / Issue: 15 / Flags: Comic / Language: German / Type: eBook'
	],
	[
		'title' => 'eBook #10 - title + title_extra + special date formatting (15 Januar 2004)',
		'data' => [
			'release' => 'Concorde.-.Die.Traumer.15.Januar.2004.Presseheft.German.Ebook-Elements',
			'section' => 'ebook'
		],
		'result' => 'Author: Concorde / Title: Die Traumer / Group: Elements / Year: 2004 / Date: 15.01.2004 / Language: German / Type: eBook'
	],
	[
		'title' => 'eBook #11 - Basic book with author and book title',
		'data' => [
			'release' => 'Gerd.Postel.-.Gestaendnisse.Eines.Falschen.Doktors.German.Ebook-Elements',
			'section' => 'ebook'
		],
		'result' => 'Author: Gerd Postel / Title: Gestaendnisse Eines Falschen Doktors / Group: Elements / Language: German / Type: eBook'
	],
	[
		'title' => 'eBook #12 - Issue is 0',
		'data' => [
			'release' => 'IDW.-.Machete.No.0.2010.Hybrid.Comic.eBook-BitBook',
			'section' => 'ebook'
		],
		'result' => 'Author: IDW / Title: Machete / Group: BitBook / Year: 2010 / Issue: 0 / Flags: Comic / Format: Hybrid / Type: eBook'
	],

	// Abook
	[
		'title' => 'Abook #1 - Title + title_extra + episode number (F04)',
		'data' => [
			'release' => 'Otfried_Preussler_-_Der_Hotzenplotz_Geht_Um-F04-(Audiobook)-DE-2001-S8',
			'section' => 'Abook'
		],
		'result' => 'Author: Otfried Preussler / Title: Der Hotzenplotz Geht Um / Group: S8 / Year: 2001 / Episode: 4 / Language: German / Type: ABook'
	],
	[
		'title' => 'Abook #2 - Simple named abook',
		'data' => [
			'release' => 'York-2CD-ABOOK-DE-2001-sUppLeX',
			'section' => 'abook'
		],
		'result' => 'Title: York / Group: sUppLeX / Year: 2001 / Source: CD / Language: German / Type: ABook'
	],
	[
		'title' => 'Abook #3 - Other version of episode number (Folge 212)',
		'data' => [
			'release' => 'Die_Drei_Fragezeichen--Folge_212_und_der_weisse_Leopard-AUDIOBOOK-WEB-DE-2021-OMA',
			'section' => 'abook'
		],
		'result' => 'Author: Die Drei Fragezeichen / Title: und der weisse Leopard / Group: OMA / Year: 2021 / Episode: 212 / Source: WEB / Language: German / Type: ABook'
	],
	[
		'title' => 'Abook #4',
		'data' => [
			'release' => 'Perry_Rhodan-SE_117_Duell_Der_Erbfeinde-ABOOK-DE-MP3CD-2021-FLUiD',
			'section' => 'abook'
		],
		'result' => 'Author: Perry Rhodan / Title: Duell Der Erbfeinde / Group: FLUiD / Year: 2021 / Episode: 117 / Source: MP3 CD / Language: German / Type: ABook'
	],
	[
		'title' => 'Abook #5',
		'data' => [
			'release' => 'Jan_Tenner_Der_Neue_Superheld-F20_Rueckkehr_Ins_Reich_Der_Azzarus-Audiobook-DE-2021-VOiCE',
			'section' => 'abook'
		],
		'result' => 'Author: Jan Tenner Der Neue Superheld / Title: Rueckkehr Ins Reich Der Azzarus / Group: VOiCE / Year: 2021 / Episode: 20 / Language: German / Type: ABook'
	],

	// XXX
	[
		'title' => 'XXX #1 - Website/Publisher + Date + Title',
		'data' => [
			'release' => 'NaughtyAmerica.com_17.10.12.Sloan.Harper.Sean.Lawless.Dirty.Wives.Club.XXX.IMAGESET-FuGLi',
			'section' => 'imgset'
		],
		'result' => 'Publisher: NaughtyAmerica.com / Title: Sloan Harper Sean Lawless Dirty Wives Club / Group: FuGLi / Year: 2017 / Date: 12.10.2017 / Flags: Imageset, XXX / Type: XXX'
	],
	[
		'title' => 'XXX #2 - XXX with episode and special flags',
		'data' => [
			'release' => 'Lustery.E727.Leo.And.Madly.A.Happy.Ending.For.Him.XXX.VERTICAL.HRp.MP4-WRB',
			'section' => 'XXX'
		],
		'result' => 'Publisher: Lustery / Title: Leo And Madly A Happy Ending For Him / Group: WRB / Episode: 727 / Flags: HR, Vertical, XXX / Format: MP4 / Type: XXX'
	],
	[
		'title' => 'XXX #3 - Falsely parsing Ost as musicvideo',
		'data' => [
			'release' => 'ClubSweethearts.24.12.25.Amelia.Ost.Sunny.May.And.Kitty.Doll88.Hardcore.XXX.2160p.MP4-VSEX',
			'section' => 'XXX-HD'
		],
		'result' => 'Publisher: ClubSweethearts / Title: Amelia Ost Sunny May And Kitty Doll88 Hardcore / Group: VSEX / Year: 2024 / Date: 25.12.2024 / Flags: XXX / Format: MP4 / Resolution: 2160p / Type: XXX'
	],

	// MusicVideo
	[
		'title' => 'MusicVideo #1 - Recorded on a live show with special date (like normal music live recording)',
		'data' => [
			'release' => 'John_Mayer-Wild_Blue_(The_Late_Show_2021-09-23)-DDC-1080p-x264-2021-SRPx',
			'section' => 'mvid'
		],
		'result' => 'Artist: John Mayer / Title: Wild Blue (The Late Show 2021-09-23) / Group: SRPx / Year: 2021 / Date: 23.09.2021 / Source: DDC / Format: x264 / Resolution: 1080p / Type: MusicVideo'
	],
	[
		'title' => 'MusicVideo #2 - Same as above, other date formatting',
		'data' => [
			'release' => 'David_Guetta_ft_Nicki_Minaj_and_FloRida-Where_Them_Girls_At_(Americas_Got_Talent_08-31-11)-HDTV-720p-X264-2011-2LC',
			'section' => 'mvid'
		],
		'result' => 'Artist: David Guetta ft. Nicki Minaj and FloRida / Title: Where Them Girls At (Americas Got Talent 08-31-11) / Group: 2LC / Year: 2011 / Date: 31.08.2011 / Source: HDTV / Format: x264 / Resolution: 720p / Type: MusicVideo'
	],
	[
		'title' => 'MusicVideo #3 - Not a TV Show, Dont parse DAT as source',
		'data' => [
			'release' => 'T-Pain_ft_Kehlani-I_Like_Dat_(Jimmy_Kimmel_Live_2021-06-09)-DDC-720p-x264-2021-SRPx',
			'section' => 'tv-hd-x264'
		],
		'result' => 'Artist: T / Title: Pain ft. Kehlani-I Like Dat (Jimmy Kimmel Live 2021-06-09) / Group: SRPx / Year: 2021 / Date: 09.06.2021 / Source: DDC / Format: x264 / Resolution: 720p / Type: MusicVideo'
	]
];

// Bulk tests. All have to pass.
function release_parser_test(): void
{
	// Some Bash color codes (looks better)
	$reset = "\33[0m";
	$bold = "\33[1m";
	//$green = "\33[92m";
	$green = "\33[32m";
	$greenlight = "\33[92m";
	$greenlightbg = "\33[102m";
	$red = "\33[31m";
	$redlight = "\33[91m";
	$redbg = "\33[41m";
	$black = "\33[30m";
	$white = "\33[97m";
	//$yellow = "\33[33m";

	// Time passed calc
	$start_time = microtime( true );

	echo PHP_EOL . 'Starting ReleaseParser tests ...' . PHP_EOL . PHP_EOL;

	$i = 1;
	$passed = 0;
	$failed = 0;

	global $tests;
	global $r;
	// Loop all test scenarios
	foreach( $tests as $test )
	{
		$r->parse( $test['data']['release'], $test['data']['section'] );

		if ( $r->__toString() == $test['result'] )
		{
			$output = $test['title'] . " / " . $r->get( 'title' );
			if ( !empty( $r->get( 'title_extra' ) ) )
				$output .= " $white-$reset " . $r->get( 'title_extra' );

			echo "$green($i)$bold$greenlight ✓ Passed:$reset $output" . PHP_EOL;
			$passed++;
		}
		else
		{
			echo "$redlight($i)$bold$red ✘ Failed:$reset " . $r->get( 'release' ) . "\n$greenlightbg$black Right > $reset " . $test['result'] . "\n$redbg$black Wrong > $reset $r\n";
			$failed++;
		}

		$i++;
		// Let tests run slower, so we can actually see if one test fails.
		// Normal test speed without usleep is about 100ms
		//usleep(15000);
	}

	echo PHP_EOL . 'All tests finished in ' . round( microtime( true ) - $start_time, 4 ) . 's' . PHP_EOL . PHP_EOL;

	echo "$bold$greenlight ✓ Passed:$reset $passed" . PHP_EOL;
	echo "$bold$red ✘ Failed:$reset $failed" . PHP_EOL;
}


// Single test for debugging.
function release_parser_test_single(): void
{
	global $r;
	echo PHP_EOL . 'Starting ReleaseParser Single test ...' . PHP_EOL . PHP_EOL;
	$release_name = 'Sub_Dub-EPs_-_Original_Masters_1993-95-2001-CHR';
	$release_section = 'MP3';
	$r->parse( $release_name, $release_section );

	// Check if expectation matches parsed.
	echo '[Original] ' . $release_name . PHP_EOL;
	echo '  [Parsed] ' . $r . PHP_EOL;

	print_r( $r );
}


/**
 * Read release names fomr file for faster checking.
 * Filename: releases.txt
 *
 * @test
 */
function release_parser_test_file(): void
{
	$handle = fopen( __DIR__ . '/releases.txt', 'r');

	if ( $handle )
	{
		global $r;
		$counter = 1;
		while ( ($line = fgets( $handle ) ) !== false)
		{
			echo $counter . ' > ' . $line;
			echo $counter . ' > ' . $r->parse( $line ) . PHP_EOL . PHP_EOL;
			$counter++;
		}

		fclose( $handle );
	}
	else
	{
		echo 'Failed to open the file';
	}
}

// Do tests.
release_parser_test();
release_parser_test_single();
//release_parser_test_file();
