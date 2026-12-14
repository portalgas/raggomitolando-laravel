<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\CheckoutPage;
use App\Livewire\CheckoutSuccessPage;
use App\Livewire\CollectionPage;
use App\Livewire\TagPage;
use App\Livewire\ProductPage;
use App\Livewire\SearchPage;
use App\Livewire\ModelliPage;
use App\Livewire\AccessoRapidoPage;
use App\Livewire\Frontend\UserDashboard;
use App\Livewire\Frontend\UserProfile;
use App\Livewire\Frontend\OrderDetail;
use App\Models\Page;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', Home::class);


Route::get('/categoria-prodotto/{slug}', CollectionPage::class)->name('collection.view');
Route::redirect('/collections/{slug}', '/prodotto/{slug}', 301); // Redirect 301 dal vecchio URL per non perdere SEO e vecchi link

Route::get('/tags/{slug}', TagPage::class)->name('tag.view');

Route::get('/prodotto/{slug}', ProductPage::class)->name('product.view');
Route::redirect('/products/{slug}', '/prodotto/{slug}', 301); // Redirect 301 dal vecchio URL per non perdere SEO e vecchi link

Route::get('search', SearchPage::class)->name('search.view');

Route::get('checkout', CheckoutPage::class)->name('checkout.view');

Route::get('checkout/success', CheckoutSuccessPage::class)->name('checkout-success.view');

Route::get('/checkout/success/{order?}', function ($order = null) {
    return view('checkout.success', ['order' => $order]);
})->name('checkout.success');

Route::get('/dashboard', UserDashboard::class)->name('dashboard')
    ->middleware(['auth', 'verified']);


Route::get('/profile', UserProfile::class)->name('profile')
    ->middleware(['auth']);

require __DIR__.'/auth.php';

Route::get('/orders/{order}', OrderDetail::class)
    ->middleware('auth')
    ->name('orders.show');

Route::get('accesso-rapido', AccessoRapidoPage::class)->name('accesso-rapido.view');

Route::get('/lasciati-ispirare-dai-nostri-modelli-a-maglia-e-all-uncinetto-per-principianti-e-per-le-piu-esperte', ModelliPage::class)->name('modelli.view');

Route::get('/{slug}', function (string $slug) {
    $page = Page::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    return view('pages.'.$page->type, compact('page'));
})->name('pages');