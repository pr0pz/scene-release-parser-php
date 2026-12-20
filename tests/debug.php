<?php

use ReleaseParser\ReleaseParser;

require_once __DIR__ . '/../vendor/autoload.php';

$parser = new ReleaseParser();

// php tests/debug.php --file
if ( ( $argv[1] ?? null ) === '--file' )
{
	$releases = new SplFileObject( __DIR__ . '/releases.txt' );
	$releases->setFlags( SplFileObject::DROP_NEW_LINE | SplFileObject::SKIP_EMPTY | SplFileObject::READ_AHEAD );

	foreach ( $releases as $index => $release )
	{
		echo ( $index + 1 ) . ' > ' . $release . PHP_EOL;
		echo $parser->parse( $release ) . PHP_EOL . PHP_EOL;
	}
	return;
}

// php tests/debug.php [release] [section]
$release = $argv[1] ?? 'Sub_Dub-EPs_-_Original_Masters_1993-95-2001-CHR';
$section = $argv[2] ?? ( isset( $argv[1] ) ? '' : 'MP3' );
$parser->parse( $release, $section );

echo '[Original] ' . $release . PHP_EOL;
echo '  [Parsed] ' . $parser . PHP_EOL;
print_r( $parser );
