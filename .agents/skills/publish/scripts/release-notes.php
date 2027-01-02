<?php

// Read only the proposed commit. Send diagnostics to stderr so stdout is reusable Markdown.
function fail( string $message ): never
{
	fwrite( STDERR, $message . PHP_EOL );
	exit( 1 );
}

function gitOutput( string ...$args ): string
{
	$process = proc_open( [ 'git', ...$args ], [ 1 => [ 'pipe', 'w' ] ], $pipes );
	if ( !is_resource( $process ) ) fail( 'Could not start Git.' );
	$output = stream_get_contents( $pipes[1] );
	fclose( $pipes[1] );
	if ( proc_close( $process ) !== 0 || $output === false ) fail( 'Could not read the Git index or base tag.' );
	return $output;
}

$base = $argv[1] ?? '';
$version = $argv[2] ?? '';
$semver = '/^(?:0|[1-9][0-9]*)(?:\.(?:0|[1-9][0-9]*)){2}$/D';
$core = preg_replace( '/-(?:alpha|beta|rc)\.[1-9][0-9]*$/D', '', $version );
if ( !str_starts_with( $base, 'v' ) || !preg_match( $semver, substr( $base, 1 ) ) || !preg_match( $semver, $core ) )
	fail( 'Usage: php release-notes.php vPREVIOUS X.Y.Z' );
if ( version_compare( $core, substr( $base, 1 ), '<=' ) ) fail( 'Version must increase.' );

$package = json_decode( gitOutput( 'show', ':composer.json' ), true, flags: JSON_THROW_ON_ERROR );
if ( $package['name'] !== 'propz/release-parser' || $package['version'] !== $version )
	fail( 'Check the package name and version in composer.json.' );

$paths = gitOutput( 'diff', '--cached', '--no-renames', '--name-only', '--diff-filter=AMT', '-z', "refs/tags/$base", '--', 'src/' );
foreach ( explode( "\0", $paths ) as $path )
{
	if ( !str_ends_with( $path, '.php' ) ) continue;
	if ( !preg_match( '/^\h*\*\h+@version\h+(\S+)/m', gitOutput( 'show', ":$path" ), $match ) || $match[1] !== $version )
		fail( "Expected @version $version in $path." );
}

$sections = preg_split( '/^## /m', gitOutput( 'show', ':CHANGELOG.md' ) );
$heading = "$version - " . ( $package['time'] ?? '' );
[ $actual, $body ] = array_pad( explode( "\n", $sections[1] ?? '', 2 ), 2, '' );
if ( trim( $actual ) !== $heading || !preg_match( '/\d{4}-\d{2}-\d{2}$/D', $heading ) || trim( $body ) === '' )
	fail( "Expected a nonempty first changelog entry headed ## $heading." );
foreach ( array_slice( $sections, 2 ) as $section )
	if ( str_starts_with( $section, "$version - " ) ) fail( "Duplicate changelog entry for $version." );

echo trim( $body ) . PHP_EOL;
