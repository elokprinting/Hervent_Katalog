<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogDownloadController;
use App\Http\Controllers\CloseLeadController;
use App\Http\Controllers\LocalSeoController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\RecordQuotationAcceptanceController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', [LanguageController::class, 'switchLang'])->name('lang.switch');

Route::get('/', HomeController::class)->name('home');
Route::view('/landing-page-paket-seminar-kit-paling-kekinian', 'landing.seminar-kit')->name('landing.seminar-kit');
Route::get('/layanan', [LocalSeoController::class, 'servicesHub'])->name('services');
Route::get('/layanan/{service}', [LocalSeoController::class, 'serviceIndex'])
    ->where('service', '[a-z0-9-]+')
    ->name('local.service.index');
Route::get('/layanan/{service}/{region}', [LocalSeoController::class, 'show'])
    ->where(['service' => '[a-z0-9-]+', 'region' => '[a-z0-9-]+'])
    ->name('local.service.region');
Route::redirect('/services', '/layanan', 301);
Route::get('/sitemap.xml', [LocalSeoController::class, 'sitemap'])->name('sitemap');
Route::get('/lp-media/{file}', function (string $file) {
    $path = public_path('images/lp-2026/' . $file);
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('file', '[A-Za-z0-9._-]+')->name('lp.media');
Route::view('/lp-paket-souvenir-paket-merchandise-corporate-gift-set-kantor-custom', 'landing.corporate-gift')->name('landing.corporate-gift');
Route::view('/souvenir-kantor-perusahaan-corporate-gift-premium-eksklusif-acara-kekinian', 'landing.corporate-gift')->name('landing.corporate-gift.souvenir-alias');
Route::view('/landing-page-google-ads-tumbler', 'landing.thumbler')->name('landing.thumbler');
Route::view('/lp-cetak-souvenir-tumbler-custom-promosi-buat-merchandise-tumbler-print-printing', 'landing.thumbler')->name('landing.thumbler.souvenir');
Route::view('/lp-cetak-buat-souvenir-buku-agenda-custom-model-kulit-print-notebook-note-book-blocknote', 'landing.buku-agenda')->name('landing.buku-agenda');
Route::view('/lp-souvenir-flashdisk-custom-cetak-merchandise-usb-fd-custom-promosi', 'landing.flashdisk')->name('landing.flashdisk');
Route::view('/lp-cetak-souvenir-flashdisk-bentuk-kartu-usb-fd-model-id-card-custom-promosi', 'landing.flashdisk')->name('landing.flashdisk.card');
Route::redirect('/lp-flashdisk-custom-promosi-souvenir-perusahaan', '/lp-souvenir-flashdisk-custom-cetak-merchandise-usb-fd-custom-promosi', 301);
Route::redirect('/flashdisk', '/lp-souvenir-flashdisk-custom-cetak-merchandise-usb-fd-custom-promosi', 301);
Route::redirect('/thumbler', '/landing-page-google-ads-tumbler', 301);
Route::redirect('/buku-agenda', '/lp-cetak-buat-souvenir-buku-agenda-custom-model-kulit-print-notebook-note-book-blocknote', 301);
Route::view('/about', 'about')->name('about');
Route::view('/portfolio', 'portfolio')->name('portfolio');
Route::view('/gift-sets-packages', 'gift-sets-packages')->name('giftsets.index');

// Struktur URL Produk Hierarkis (/produk -> /produk/{kategori} -> /produk/{kategori}/{slug})
Route::get('/produk', [ProductsController::class, 'index'])->name('products.index');
Route::get('/produk/{category}', [ProductsController::class, 'index'])
    ->where('category', '[a-z0-9-]+')
    ->name('products.category');
Route::get('/produk/{category}/{product:slug}', [ProductsController::class, 'show'])
    ->where('category', '[a-z0-9-]+')
    ->name('products.show');

// Redirect 301 permanen dari URL produk lama agar tidak pernah 404
Route::get('/products', [ProductsController::class, 'legacyIndexRedirect'])->name('products.legacy.index');
Route::redirect('/product', '/produk', 301)->name('products.legacy.root');
Route::get('/product/{product:slug}', [ProductsController::class, 'legacyShowRedirect'])->name('products.legacy.show');
Route::get('/katalog', [CatalogDownloadController::class, 'direct'])->name('catalog.direct');
Route::post('/catalog/download', CatalogDownloadController::class)->name('catalog.download');
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProductionBlogController;
use App\Http\Controllers\ProductionAuthController;

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Production Login (tidak perlu middleware)
Route::get('/production/login', [ProductionAuthController::class, 'showLogin'])->name('production.login');
Route::post('/production/login', [ProductionAuthController::class, 'login'])->middleware('throttle:5,5')->name('production.login.submit');
Route::post('/production/logout', [ProductionAuthController::class, 'logout'])->name('production.logout');

// Production Area (dilindungi middleware password)
Route::prefix('production')->middleware(\App\Http\Middleware\ProductionAccess::class)->group(function () {
    Route::get('/blog-editor', [ProductionBlogController::class, 'index'])->name('production.blog.index');
    Route::post('/blog/store', [ProductionBlogController::class, 'store'])->name('production.blog.store');
    Route::delete('/blog/{blog}', [ProductionBlogController::class, 'destroy'])->name('production.blog.destroy');
    Route::post('/product/store', [ProductionBlogController::class, 'storeProduct'])->name('production.product.store');
    Route::put('/product/{product}', [ProductionBlogController::class, 'updateProduct'])->name('production.product.update');
    Route::delete('/product/{product}', [ProductionBlogController::class, 'destroyProduct'])->name('production.product.destroy');
});

// ERP closing workflow. The route layer requires authentication; the policies
// additionally restrict the action to the Sales PIC or a system administrator.
Route::scopeBindings()->middleware('auth')->prefix('erp')->group(function () {
    Route::post('/leads/{lead}/quotations/{quotation}/acceptance', RecordQuotationAcceptanceController::class)
        ->name('erp.quotations.acceptance.store');
    Route::post('/leads/{lead}/close', CloseLeadController::class)
        ->name('erp.leads.close');
});
