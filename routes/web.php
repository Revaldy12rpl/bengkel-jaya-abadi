<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Demo\DemoController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Pos\SupplierController;
use App\Http\Controllers\Pos\CustomerController;
use App\Http\Controllers\Pos\MechanicController;
use App\Http\Controllers\Pos\ServiceController;
use App\Http\Controllers\Pos\ServiceHistoryController;
use App\Http\Controllers\Pos\VehicleController;
use App\Http\Controllers\Pos\UnitController;
use App\Http\Controllers\Pos\CategoryController;
use App\Http\Controllers\Pos\ProductController;
use App\Http\Controllers\Pos\MasterDiscountController;
use App\Http\Controllers\Pos\ManageDiscountController;
use App\Http\Controllers\Pos\LocationController;
use App\Http\Controllers\Pos\PurchaseController;
use App\Http\Controllers\Pos\DefaultController;
use App\Http\Controllers\Pos\InvoiceController;
use App\Http\Controllers\Pos\WorkOrderController;
use App\Http\Controllers\StockMovementController;


Route::get('/', function () {
    return view('welcome');
});


Route::controller(DemoController::class)->group(function () {
    Route::get('/about', 'Index')->name('about.page')->middleware('check');
    Route::get('/contact', 'ContactMethod')->name('cotact.page');
});


 // Admin All Route 
Route::controller(AdminController::class)->group(function () {
    Route::get('/admin/logout', 'destroy')->name('admin.logout');
    Route::get('/admin/profile', 'Profile')->name('admin.profile');
    Route::get('/edit/profile', 'EditProfile')->name('edit.profile');
    Route::post('/store/profile', 'StoreProfile')->name('store.profile');

    Route::get('/change/password', 'ChangePassword')->name('change.password');
    Route::post('/update/password', 'UpdatePassword')->name('update.password');
     
});

Route::controller(SupplierController::class)->group(function () {
    Route::get('/supplier/all', 'SupplierAll')->name('supplier.all'); 
    Route::get('/supplier/add', 'SupplierAdd')->name('supplier.add'); 
    Route::post('/supplier/store', 'SupplierStore')->name('supplier.store');
    Route::get('/supplier/edit/{id}', 'SupplierEdit')->name('supplier.edit'); 
    Route::post('/supplier/update', 'SupplierUpdate')->name('supplier.update');
     Route::get('/supplier/delete/{id}', 'SupplierDelete')->name('supplier.delete');
});

// Pelanggan: kasir kelola, kepala_bengkel lihat (matriks 3.2)
Route::middleware('auth')->controller(CustomerController::class)->group(function () {
    Route::get('/customer/all', 'CustomerAll')->name('customer.all')->middleware('role:kasir,kepala_bengkel');

    Route::middleware('role:kasir')->group(function () {
        Route::get('/customer/add', 'CustomerAdd')->name('customer.add');
        Route::post('/customer/store', 'CustomerStore')->name('customer.store');
        Route::get('/customer/edit/{id}', 'CustomerEdit')->name('customer.edit');
        Route::post('/customer/update', 'CustomerUpdate')->name('customer.update');
        Route::delete('/customer/delete/{id}', 'CustomerDelete')->name('customer.delete');
    });
});

// Kendaraan: kasir kelola, kepala_bengkel lihat (matriks 3.2, BR-01)
Route::middleware('auth')->controller(VehicleController::class)->group(function () {
    Route::get('/vehicle/all', 'VehicleAll')->name('vehicle.all')->middleware('role:kasir,kepala_bengkel');

    Route::middleware('role:kasir')->group(function () {
        Route::get('/vehicle/add', 'VehicleAdd')->name('vehicle.add');
        Route::post('/vehicle/store', 'VehicleStore')->name('vehicle.store');
        Route::get('/vehicle/edit/{id}', 'VehicleEdit')->name('vehicle.edit');
        Route::post('/vehicle/update', 'VehicleUpdate')->name('vehicle.update');
        Route::delete('/vehicle/delete/{id}', 'VehicleDelete')->name('vehicle.delete');
    });
});

// Master jasa dan tarif: kasir/kepala_bengkel lihat, kepala_bengkel kelola (matriks 3.2)
Route::middleware('auth')->controller(ServiceController::class)->group(function () {
    Route::get('/service/all', 'ServiceAll')->name('service.all')->middleware('role:kasir,kepala_bengkel');

    Route::middleware('role:kepala_bengkel')->group(function () {
        Route::get('/service/add', 'ServiceAdd')->name('service.add');
        Route::post('/service/store', 'ServiceStore')->name('service.store');
        Route::get('/service/edit/{id}', 'ServiceEdit')->name('service.edit');
        Route::post('/service/update', 'ServiceUpdate')->name('service.update');
        Route::delete('/service/delete/{id}', 'ServiceDelete')->name('service.delete');
    });
});

// Data mekanik: kasir/kepala_bengkel lihat, kepala_bengkel kelola (matriks 3.2)
Route::middleware('auth')->controller(MechanicController::class)->group(function () {
    Route::get('/mechanic/all', 'MechanicAll')->name('mechanic.all')->middleware('role:kasir,kepala_bengkel');

    Route::middleware('role:kepala_bengkel')->group(function () {
        Route::get('/mechanic/add', 'MechanicAdd')->name('mechanic.add');
        Route::post('/mechanic/store', 'MechanicStore')->name('mechanic.store');
        Route::get('/mechanic/edit/{id}', 'MechanicEdit')->name('mechanic.edit');
        Route::post('/mechanic/update', 'MechanicUpdate')->name('mechanic.update');
        Route::delete('/mechanic/delete/{id}', 'MechanicDelete')->name('mechanic.delete');
    });
});

// Riwayat servis per kendaraan: lihat untuk semua role (matriks 3.2, 2.3, T-16)
Route::middleware('auth')->controller(ServiceHistoryController::class)->group(function () {
    Route::get('/service-history', 'ServiceHistoryAll')->name('service-history.all')
        ->middleware('role:kasir,mekanik,kepala_bengkel');
});

Route::controller(UnitController::class)->group(function () {
    Route::get('/unit/all', 'UnitAll')->name('unit.all');
    Route::get('/unit/add', 'UnitAdd')->name('unit.add');
    Route::post('/unit/store', 'UnitStore')->name('unit.store');
    Route::get('/unit/edit/{id}', 'UnitEdit')->name('unit.edit');
    Route::post('/unit/update', 'UnitUpdate')->name('unit.update');
    Route::delete('/unit/delete/{id}', 'UnitDelete')->name('unit.delete');
});

Route::controller(CategoryController::class)->group(function () {
    Route::get('/category/all', 'CategoryAll')->name('category.all'); 
    Route::get('/category/add', 'CategoryAdd')->name('category.add');
    Route::post('/category/store', 'CategoryStore')->name('category.store');
     Route::get('/category/edit/{id}', 'CategoryEdit')->name('category.edit');
    Route::post('/category/update', 'CategoryUpdate')->name('category.update');
    Route::get('/category/delete/{id}', 'CategoryDelete')->name('category.delete');

     
});

Route::controller(PurchaseController::class)->group(function () {
    Route::get('/product/all', 'ProductAll')->name('product.all'); 
    Route::get('/product/add', 'ProductAdd')->name('product.add');
    Route::post('/product/store', 'ProductStore')->name('product.store');
    Route::get('/product/edit/{id}', 'ProductEdit')->name('product.edit');
    Route::post('/product/update', 'ProductUpdate')->name('product.update');
    Route::delete('/product/delete/{id}', 'ProductDelete')->name('product.delete');
});

Route::middleware('auth')->controller(LocationController::class)->group(function () {
    Route::get('/location/all', 'LocationAll')->name('location.all');
    Route::get('/location/add', 'LocationAdd')->name('location.add');
    Route::post('/location/store', 'LocationStore')->name('location.store');
    Route::get('/location/edit/{id}', 'LocationEdit')->name('location.edit');
    Route::put('/location/update/{id}', 'LocationUpdate')->name('location.update');
    Route::delete('/location/delete/{id}', 'LocationDelete')->name('location.delete');
});

Route::middleware('auth')->group(function () {
    Route::resource('master-discounts', MasterDiscountController::class);
    Route::resource('manage-discounts', ManageDiscountController::class);
});
 
Route::controller(PurchaseController::class)->group(function () {
    Route::get('/purchase/all', 'PurchaseAll')->name('purchase.all'); 
    Route::get('/purchase/add', 'PurchaseAdd')->name('purchase.add');
      Route::post('/purchase/store', 'PurchaseStore')->name('purchase.store');
      Route::get('/purchase/delete/{id}', 'PurchaseDelete')->name('purchase.delete');
    Route::get('/purchase/pending', 'PurchasePending')->name('purchase.pending');
    Route::get('/purchase/approve/{id}', 'PurchaseApprove')->name('purchase.approve'); 

});

// Invoice All Route 
Route::controller(InvoiceController::class)->group(function () {
    Route::get('/invoice/all', 'InvoiceAll')->name('invoice.all'); 
    Route::get('/invoice/add', 'invoiceAdd')->name('invoice.add');
     Route::post('/invoice/store', 'InvoiceStore')->name('invoice.store');
     
});

// Default All Route 
Route::controller(DefaultController::class)->group(function () {
    Route::get('/get-category', 'GetCategory')->name('get-category'); 
    Route::get('/get-product', 'GetProduct')->name('get-product'); 
    Route::get('/check-product', 'GetStock')->name('check-product-stock'); 

    
     
     
});


Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';

// Work Order All Route — hak akses sesuai matriks 3.2 (logika controller tidak diubah)
Route::middleware(['auth'])->controller(WorkOrderController::class)->group(function () {
    Route::get('/work-order/all', 'index')->name('work-order.all')->middleware('role:kasir,mekanik,kepala_bengkel');

    // Kasir: membuat WO, estimasi, pembayaran, menghapus detail
    Route::middleware('can:manage-wo')->group(function () {
        Route::get('/work-order/add', 'create')->name('work-order.add');
        Route::post('/work-order/store', 'store')->name('work-order.store');
        Route::post('/work-order/{id}/approve-estimate', 'approveEstimate')->name('work-order.approve-estimate');
        Route::post('/work-order/{id}/payment', 'processPayment')->name('work-order.payment');
        Route::delete('/work-order/service/{serviceDetailId}/remove', 'removeService')->name('work-order.service.remove');
        Route::delete('/work-order/part/{partId}/remove', 'removePart')->name('work-order.part.remove');
    });

    // Lihat detail: semua role, tetapi mekanik hanya WO miliknya (WorkOrderPolicy)
    Route::get('/work-order/detail/{id}', 'show')->name('work-order.show')
        ->middleware(['role:kasir,mekanik,kepala_bengkel', 'wo-owner']);

    // Tambah jasa/sparepart: kasir atau mekanik pada WO miliknya
    Route::middleware(['role:kasir,mekanik', 'wo-owner'])->group(function () {
        Route::post('/work-order/{id}/add-service', 'addService')->name('work-order.add-service');
        Route::post('/work-order/{id}/add-part', 'addPart')->name('work-order.add-part');
    });

    // Tandai sparepart terpakai: mekanik pada WO miliknya
    Route::post('/work-order/part/{partId}/used', 'markPartUsed')->name('work-order.part.used')
        ->middleware(['can:work-on-wo', 'wo-owner']);

    // Transisi status: kasir -> batal; mekanik -> dikerjakan/selesai pada WO miliknya
    Route::post('/work-order/{id}/status', 'updateStatus')->name('work-order.status')
        ->middleware('wo-status-access');
});

Route::middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/stock-movements', [StockMovementController::class, 'index'])
        ->name('stock-movements.index');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])
        ->name('stock-movements.store');
});

// Route::get('/contact', function () {
//     return view('contact');
// });
