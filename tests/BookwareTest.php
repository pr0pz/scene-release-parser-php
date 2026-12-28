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
		->and( $parser->get( 'title' ) )->toBe( 'Introduction To PHP' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' )
		->and( $parser->get( 'section' ) )->toBe( 'BOOKWARE' );
} );

test( 'A multi-word provider and its separator stay out of the course title', function () {
	$parser = new ReleaseParser( 'The.Great.Courses.Plus.-.Our.Night.Sky.2010.BOOKWARE-LERNSTUF', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'The.Great.Courses.Plus' )
		->and( $parser->get( 'title' ) )->toBe( 'Our Night Sky 2010' );
} );

test( 'An underscore-separated provider identifies an untagged course', function () {
	$parser = new ReleaseParser( 'EXPANDING_SECURITY_CISSP_8_DOMAINS-iLLiTERATE' );

	expect( $parser->get( 'source' ) )->toBe( 'Expanding_Security' )
		->and( $parser->get( 'title' ) )->toBe( 'CISSP 8 DOMAINS' )
		->and( $parser->get( 'type' ) )->toBe( 'Bookware' );
} );

test( 'A tutorial tag identifies a provider that also occurs as an artist', function () {
	$parser = new ReleaseParser( 'Truefire.Folk.Genre.Study.TUTORiAL-ADSR', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'Truefire' )
		->and( $parser->get( 'title' ) )->toBe( 'Folk Genre Study' );
} );

test( 'Only trailing flags are removed from an untagged course title', function () {
	$parser = new ReleaseParser( 'Udemy.Blender.to.Unreal.Engine.5.The.Complete.Beginners.Guide.NFOFIX-AG', 'BOOKWARE' );

	expect( $parser->get( 'title' ) )->toBe( 'Blender to Unreal Engine 5 The Complete Beginners Guide' );
} );

test( 'A disc suffix after the tutorial tag stays out of the title', function () {
	$parser = new ReleaseParser( 'Lynda.com.Get.in.the.Mix.with.Logic.Pro.TUTORiAL.DVDR-DYNAMiCS', 'BOOKWARE' );

	expect( $parser->get( 'source' ) )->toBe( 'Lynda.com' )
		->and( $parser->get( 'title' ) )->toBe( 'Get in the Mix with Logic Pro' );
} );

test( 'A separated update date before the group is a Bookware version', function () {
	$parser = new ReleaseParser( 'Linkedin.Learning.Excel.Weekly.Challenge.UPDATE.2019.06.21-APoLLo', 'BOOKWARE' );

	expect( $parser->get( 'version' ) )->toBe( '2019.06.21' )
		->and( $parser->get( 'title' ) )->toBe( 'Excel Weekly Challenge' );
} );

test( 'A named update month stays out of the course title', function () {
	$parser = new ReleaseParser( 'Linkedin.Learning.-.JMeter.Performance.And.Load.Testing.UPDATED.January.2026.BOOKWARE-LERNSTUF', 'BOOKWARE' );

	expect( $parser->get( 'version' ) )->toBe( 'January.2026' )
		->and( $parser->get( 'title' ) )->toBe( 'JMeter Performance And Load Testing' );
} );
