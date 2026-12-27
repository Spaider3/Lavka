<?php
declare(strict_types=1);

use App\Core\Router;
use App\Controllers\{HomeController, CatalogController, ProductController, ShopController, CartController, AuthController,
    AccountController, OrderController, MessageController, SellerController, AdminController};

$r = new Router();
$A = ['auth'];

$r->get('/', [HomeController::class, 'index']);

// Каталог, товары, магазины
$r->get('/catalog', [CatalogController::class, 'index']);
$r->get('/catalog/{slug}', [CatalogController::class, 'index']);
$r->get('/product/{slug}', [ProductController::class, 'show']);
$r->post('/product/{slug}/review', [ProductController::class, 'review'], $A);
$r->post('/favorite/{id}', [ProductController::class, 'favorite'], $A);
$r->get('/shops', [ShopController::class, 'index']);
$r->get('/shop/{slug}', [ShopController::class, 'show']);

// Корзина и оплата
$r->get('/cart', [CartController::class, 'index'], $A);
$r->post('/cart/add', [CartController::class, 'add'], $A);
$r->post('/cart/update', [CartController::class, 'update'], $A);
$r->post('/cart/remove/{id}', [CartController::class, 'remove'], $A);
$r->post('/checkout', [CartController::class, 'checkout'], $A);

// Вход
$r->get('/login', [AuthController::class, 'loginForm']);
$r->post('/login', [AuthController::class, 'login']);
$r->get('/register', [AuthController::class, 'registerForm']);
$r->post('/register', [AuthController::class, 'register']);
$r->post('/logout', [AuthController::class, 'logout'], $A);

// Профиль
$r->get('/account', [AccountController::class, 'index'], $A);
$r->get('/account/orders', [AccountController::class, 'orders'], $A);
$r->get('/account/favorites', [AccountController::class, 'favorites'], $A);
$r->get('/account/wallet', [AccountController::class, 'wallet'], $A);
$r->post('/account/wallet/topup', [AccountController::class, 'topup'], $A);
$r->get('/account/settings', [AccountController::class, 'settings'], $A);
$r->post('/account/settings/email', [AccountController::class, 'updateEmail'], $A);
$r->post('/account/settings/password', [AccountController::class, 'updatePassword'], $A);
$r->get('/account/sessions', [AccountController::class, 'sessions'], $A);
$r->post('/account/sessions/revoke-others', [AccountController::class, 'revokeOthers'], $A);
$r->post('/account/sessions/{id}/revoke', [AccountController::class, 'revokeSession'], $A);

// Заказы (покупатель и продавец)
$r->get('/orders/{id}', [OrderController::class, 'show'], $A);
$r->post('/orders/{id}/{action}', [OrderController::class, 'act'], $A);

// Сообщения
$r->get('/messages', [MessageController::class, 'index'], $A);
$r->get('/messages/{username}', [MessageController::class, 'thread'], $A);
$r->post('/messages/{username}', [MessageController::class, 'send'], $A);

// Кабинет продавца
$r->get('/seller', [SellerController::class, 'dashboard'], $A);
$r->post('/seller/shop', [SellerController::class, 'saveShop'], $A);
$r->get('/seller/products', [SellerController::class, 'products'], ['auth', 'seller']);
$r->get('/seller/products/new', [SellerController::class, 'productForm'], ['auth', 'seller']);
$r->post('/seller/products/new', [SellerController::class, 'productSave'], ['auth', 'seller']);
$r->get('/seller/products/{id}/edit', [SellerController::class, 'productForm'], ['auth', 'seller']);
$r->post('/seller/products/{id}/edit', [SellerController::class, 'productSave'], ['auth', 'seller']);
$r->post('/seller/products/{id}/toggle', [SellerController::class, 'toggle'], ['auth', 'seller']);
$r->get('/seller/orders', [SellerController::class, 'orders'], ['auth', 'seller']);

// Админка
$r->get('/admin', [AdminController::class, 'index'], ['admin']);
$r->post('/admin/categories', [AdminController::class, 'addCategory'], ['admin']);
$r->post('/admin/categories/{id}/delete', [AdminController::class, 'deleteCategory'], ['admin']);
$r->post('/admin/users/{id}/topup', [AdminController::class, 'topup'], ['admin']);

return $r;
