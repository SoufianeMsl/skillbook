<?php
// Skillbook portfolio deployment. No shared accounts or merchant credentials.
ini_set('display_errors','0');
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: base-uri 'none'; object-src 'none'; form-action 'self'; frame-ancestors 'self'");

function go(string $path): never {
    header('Location: '.$path, true, 303);
    exit;
}

function saveDemo(string $name, array $data): void {
    setcookie($name, json_encode($data), [
        'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Lax'
    ]);
}

function readDemo(string $name): array {
    $data = json_decode((string)($_COOKIE[$name] ?? ''), true, 6);
    return is_array($data) ? $data : [];
}

// The only values accepted from the cookie are catalogue IDs and bounded counts.
// Every price and label comes from the original product table.
function validItems(mixed $input): array {
    global $stock;
    $items = [];
    if (is_array($input)) {
        foreach ($input as $id => $n) {
            if (is_int($id) && isset($stock[$id]) && is_int($n) && $n > 0) {
                $items[$id] = min($stock[$id], $n);
            }
        }
    }
    return $items;
}

function putCart(array $cart): void {
    $_SESSION['cart'] = validItems($cart);
    saveDemo('sb_cart', $_SESSION['cart']);
}

function rememberOrder(array $items): int {
    global $history;
    $history[] = [time(), validItems($items)];
    $history = array_slice($history,-4);
    saveDemo('sb_preview', $history);
    return count($history);
}

$root = dirname(__DIR__).'/views/';
$pages = [
    'index'=>'index', 'about'=>'about', 'contact'=>'contact',
    'produits-list'=>'produits/list', 'produits-details'=>'produits/details',
    'cart-cart'=>'cart/cart', 'cart-checkout'=>'cart/checkout',
    'cart-add_to_cart'=>'cart/add_to_cart', 'cart-remove_from_cart'=>'cart/remove_from_cart',
    'auth-login'=>'auth/login', 'auth-register'=>'auth/register', 'auth-logout'=>'auth/logout',
    'account-index'=>'account/index', 'account-edit_profile'=>'account/edit_profile',
    'account-order_details'=>'account/order_details'
];
$path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '', '/');
$screen = $_GET['screen'] ?? ($path === '' ? 'index' : str_replace('/','-',preg_replace('/\.php$/','',$path)));
if (!is_string($screen) || !isset($pages[$screen])) {
    http_response_code(404);
    exit('Page introuvable');
}
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET','HEAD','POST'], true)) {
    http_response_code(405);
    exit;
}
if ($post && ($_SERVER['HTTP_SEC_FETCH_SITE'] ?? '') === 'cross-site') {
    http_response_code(403);
    exit;
}

$pdo = new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$pdo->exec(file_get_contents($root.'catalogue.sql'));
$stock = $pdo->query('SELECT id, stock FROM products')->fetchAll(PDO::FETCH_KEY_PAIR);
$pdo->exec("INSERT INTO users (id, nom, prenom, email, password, role) VALUES (1, 'Démo', 'Visiteur', 'visiteur@example.invalid', '', 'client')");
$_SESSION = ['cart'=>validItems(readDemo('sb_cart'))];
if (readDemo('sb_guest') === [1]) {
    $_SESSION += ['user_id'=>1,'nom'=>'Démo','role'=>'client'];
}
if ($screen === 'auth-logout') {
    foreach (['sb_guest','sb_cart','sb_preview'] as $name) saveDemo($name,[]);
    go('/');
}
if ($post && in_array($screen,['auth-login','auth-register'],true)) {
    saveDemo('sb_guest',[1]);
    go($_SESSION['cart'] ? '/cart/checkout.php' : '/produits/list.php');
}
if ((str_starts_with($screen,'account-') || $screen === 'cart-checkout') && !isset($_SESSION['user_id'])) {
    go('/auth/login.php');
}

$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
$_GET['id'] = $id;
$basket = $_SESSION['cart'];
if ($screen === 'cart-add_to_cart') {
    $productId = filter_var($_POST['product_id'] ?? 0,FILTER_VALIDATE_INT);
    $quantity = filter_var($_POST['quantity'] ?? 1,FILTER_VALIDATE_INT);
    if ($post && isset($stock[$productId]) && $quantity > 0) {
        $basket[$productId] = ($basket[$productId] ?? 0) + min($stock[$productId],$quantity);
        putCart($basket);
    }
    go('/cart/cart.php');
}
if ($screen === 'cart-remove_from_cart') {
    unset($basket[$id]);
    putCart($basket);
    go('/cart/cart.php');
}
if ($screen === 'cart-cart' && isset($_GET['action'])) {
    if (isset($basket[$id])) {
        $basket[$id] += match ($_GET['action']) {'increase'=>1, 'decrease'=>-1, default=>0};
        putCart($basket);
    }
    go('/cart/cart.php');
}

// Replay up to four sample orders in an in-memory database for the account views.
$history = [];
foreach (array_slice(readDemo('sb_preview'),-4) as $entry) {
    if (!is_array($entry) || !is_int($entry[0] ?? null) || $entry[0]<1 || $entry[0]>time()) continue;
    $lines = validItems($entry[1] ?? []);
    if (!$lines) continue;
    $history[] = [$entry[0],$lines];
    $orderNo = count($history);
    $q = $pdo->prepare("INSERT INTO orders(id,user_id,total,statut,date_commande,adresse_livraison) VALUES(?,1,0,'Simulation',?,?)");
    $q->execute([$orderNo,date('Y-m-d H:i:s',$entry[0]),json_encode(['adresse'=>'Adresse fictive','ville'=>'Casablanca','province'=>'Casablanca-Settat','code_postal'=>'20000'])]);
    $q = $pdo->prepare('INSERT INTO order_details(order_id,product_id,quantite,prix) SELECT ?,id,?,prix FROM products WHERE id=?');
    foreach ($lines as $pid=>$qty) $q->execute([$orderNo,$qty,$pid]);
}
$pdo->exec('UPDATE orders SET total=(SELECT SUM(quantite*prix) FROM order_details WHERE order_id=orders.id)');
require $root.$pages[$screen].'.php';
