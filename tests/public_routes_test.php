<?php
declare(strict_types=1);
require dirname(__DIR__) . '/src/Support/PublicRoutes.php';
use App\Support\PublicRoutes;

$count = 0;
function expect(bool $ok, string $message): void {
    global $count;
    if (!$ok) { fwrite(STDERR, "FAIL: $message\n"); exit(1); }
    ++$count;
}
$map = [
    'filete-don-bernando' => 'filete-don-bernardo',
    'corvina-en-papillote' => 'corvina-al-papillote',
    'churrasco-maya-8onz' => 'churrasco-maya',
    'cowboy-steak' => 'cowboy',
    'filete-jalapeno-8onz' => 'filete-jalapeno',
    'chorizo-el-zaguan-1-libra' => 'chorizo-el-zaguan',
    'hummus' => 'trio-de-humus',
    'ensalada-cesar-con-pollo' => 'ensalada-el-zaguan',
    'ensalada-cesar-con-camarones' => 'ensalada-el-zaguan-camarones',
    'tabule-con-quinoa' => 'ensalada-tabule',
    'sopa-de-tomate' => 'sopa-de-tomate-el-zaguan',
    'sopa-de-tortilla' => 'sopa-de-tortilla-el-zaguan',
    'tacon-alto-12oz' => 'tacon-alto',
    'filete-el-zaguan' => 'filete-zaguan',
    'filete-a-la-pimienta-8onz' => 'filete-a-la-pimienta',
    'stroganoff-8oz' => 'stroganoff',
    'costilla-hermoseada' => 'costillas-de-cerdo-hermoseada',
    'filete-de-pollo-salsa' => 'pollo-en-salsa-de-hongo-o-naranja',
    'pincho-de-pollo-salty' => 'pincho-de-pollo-satay',
    'costa-brava-corvina' => 'corvina-costa-brava',
    'filete-pescado-menier' => 'filete-de-pescado-en-salsa-menier',
    'filete-pescado-picata' => 'filete-de-pescado-picata',
    'fettuccine-con-pollo' => 'fettuccine-alfredo-o-pomodoro-con-pollo',
    'fettuccine-con-pomodoro' => 'fettuccine-al-pomodoro',
    'hamburguesa' => 'hamburguesa-el-zaguan',
    'gaseosas-en-lata' => 'gaseosas-lata',
    'gaseosas' => 'gaseosa',
    'cafe-expresso' => 'espresso',
    'agua' => 'botella-de-agua',
];
expect(PublicRoutes::MENU_ALIASES === $map, 'Expected historical alias list');
$items = [];
foreach ($map as $target) { $items[$target] = ['slug' => $target, 'is_available' => 1]; }
$items['camaron-caribeno'] = ['slug' => 'camaron-caribeno', 'is_available' => 1];
$items['camaron-ajillo-o-a-la-parrilla'] = ['slug' => 'camaron-ajillo-o-a-la-parrilla', 'is_available' => 1];
$lookup = static function (string $slug) use (&$items): ?array { return $items[$slug] ?? null; };
$journal = static fn(string $slug): ?array => $slug === 'story-of-el-zaguan' ? ['slug' => $slug] : null;
foreach ($map as $source => $target) {
    expect(PublicRoutes::legacy('/menu/' . $source, $lookup) === ['redirect'=>'/menu/' . $target . '/'], 'Redirect ' . $source);
    $saved = $items[$target];
    unset($items[$target]);
    expect(PublicRoutes::legacy('/menu/' . $source, $lookup) === [], 'No redirect to missing ' . $target);
    $items[$target] = $saved;
    $items[$source] = ['slug'=>$source, 'is_available'=>1];
    expect(PublicRoutes::legacy('/menu/' . $source, $lookup) === [], 'Existing original wins ' . $source);
    unset($items[$source]);
}
expect(isset(PublicRoutes::legacy(PublicRoutes::SHRIMP_PATH,$lookup)['choices']), 'Two choices restored');
expect(count(PublicRoutes::legacy(PublicRoutes::SHRIMP_PATH,$lookup)['choices']) === 2, 'Both shrimp variants');
unset($items['camaron-ajillo-o-a-la-parrilla']);
expect(PublicRoutes::legacy(PublicRoutes::SHRIMP_PATH,$lookup) === ['redirect'=>'/menu/camaron-caribeno/'], 'Only remaining shrimp variant');
unset($items['camaron-caribeno']);
expect(PublicRoutes::legacy(PublicRoutes::SHRIMP_PATH,$lookup) === [], 'No shrimp variants: do not redirect to unrelated page');
expect(PublicRoutes::legacy('/drinks-and-desserts',$lookup) === ['redirect'=>'/beverages/'], 'One-hop drink alias');
foreach (PublicRoutes::STATIC_PAGES as $path) expect(PublicRoutes::isPage($path,$lookup,$journal), 'Known public page ' . $path);
expect(PublicRoutes::isPage('/menu/cowboy',$lookup,$journal), 'Existing menu item');
expect(PublicRoutes::isPage('/journal/story-of-el-zaguan',$lookup,$journal), 'Existing journal article');
foreach (['/made-up','/menu/made-up','/journal/made-up','/staff','/reservations','/robots.txt','/sitemap.xml'] as $p) {
    expect(!PublicRoutes::isPage($p,$lookup,$journal), 'Do not redirect ' . $p);
}
echo "PASS: $count assertions\n";
