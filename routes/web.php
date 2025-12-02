<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectricController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\LogisticController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\QcController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

//login
Route::get('/', function () {
    return view('auth.login');
});
Route::post('login', [AuthController::class, 'loginProses'])->name('loginProses');

//logout
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

//midleware
route::middleware('checkLogin')->group(function () {
//dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('inputperhitungan', [DashboardController::class, 'input'])->name('inputperhitungan');
//riwayat
    Route::get('/riwayat-penilaian', [RiwayatController::class, 'index'])->name('riwayat');
    Route::delete('/riwayat-penilaian/{id}', [RiwayatController::class, 'destroySingle'])->name('riwayat.destroy.single');
    Route::delete('/riwayat-penilaian', [RiwayatController::class, 'destroyAll'])->name('riwayat.destroy.all');
    Route::get('/riwayat-penilaian/export', [RiwayatController::class, 'exportExcel'])->name('riwayat.export');

//user
    Route::get('user', [UserController::class, 'index'])->name('user');
    Route::get('user/create', [UserController::class, 'create'])->name('userCreate');
    Route::post('user/store', [UserController::class, 'store'])->name('userStore');
    Route::get('user/destroy/{id}', [UserController::class, 'destroy'])->name('userDestroy');
    Route::get('user/edit/{id}', [UserController::class, 'edit'])->name('userEdit');
    Route::post('user/update/{id}', [UserController::class, 'update'])->name('userUpdate');
//datakaryawan
    Route::get('datakaryawan', [KaryawanController::class, 'index'])->name('datakaryawan');
    Route::get('datakaryawan/export', [KaryawanController::class, 'export'])->name('Export');
    Route::post('datakaryawan/simpan-riwayat', [KaryawanController::class, 'simpanRiwayatSemuaDivisi'])->name('karyawan.simpanRiwayat.semuaDivisi');

    //maintenance
    Route::get('datakaryawan/maintenance', [MaintenanceController::class, 'maintenance'])->name('Mtc');
    Route::get('datakaryawan/maintenance/create', [MaintenanceController::class, 'Mtccreate'])->name('Mtccreate');
    Route::post('datakaryawan/mtc/store', [MaintenanceController::class, 'store'])->name('Mtcstore');
    Route::delete('datakaryawan/mtc/destroy/{id}', [MaintenanceController::class, 'destroy'])->name('Mtcdestroy');
    Route::post('Maintenance/{id}/reset', [MaintenanceController::class, 'reset'])->name('Maintenancereset');
    Route::get('datakaryawan/mtc/edit/{id}', [MaintenanceController::class, 'edit'])->name('Mtcedit');
    Route::post('datakaryawan/mtc/update/{id}', [MaintenanceController::class, 'update'])->name('Mtcupdate');
    Route::get('datakaryawan/mtc/input', [MaintenanceController::class, 'input'])->name('inputmtc');
    Route::put('mtc/update-all', [MaintenanceController::class, 'updateAll'])->name('mtc.updateAll');
    Route::post('/mtcreset-all', [MaintenanceController::class, 'resetAllPenilaian'])->name('mtc.reset.all');
    Route::post('/maintenance/simpan-riwayat/all', [MaintenanceController::class, 'simpanRiwayatAll'])->name('maintenance.simpanRiwayat.all');
    //Qc
    Route::get('datakaryawan/qc', [QcController::class, 'qc'])->name('Qc');
    Route::get('datakaryawan/qc/create', [QcController::class, 'createqc'])->name('createQc');
    Route::post('datakaryawan/store', [QcController::class, 'store'])->name('Qcstore');
    Route::delete('datakaryawan/qc/destroy/{id}', [QcController::class, 'destroy'])->name('qcDestroy');
    Route::post('Qc/{id}/reset', [QcController::class, 'reset'])->name('Qcreset');
    Route::get('datakaryawan/qc/edit/{id}', [QcController::class, 'edit'])->name('qcEdit');
    Route::post('datakaryawan/qc/update/{id}', [QcController::class, 'update'])->name('qcUpdate');
    Route::get('datakaryawan/Qc/input', [QcController::class, 'input'])->name('inputqc');
    Route::put('Qc/update-all', [QcController::class, 'updateAll'])->name('qc.updateAll');
    Route::post('/Qcreset-all', [QcController::class, 'resetAllPenilaian'])->name('qc.reset.all');
    Route::post('/qc/simpan-riwayat/all', [QcController::class, 'simpanRiwayatAll'])->name('qc.simpanRiwayat.all');
    //Electric
    Route::get('datakaryawan/electric', [ElectricController::class, 'electric'])->name('Electric');
    Route::get('datakaryawan/electric/create', [ElectricController::class, 'create'])->name('Electriccreate');
    Route::post('datakaryawan/electric/store', [ElectricController::class, 'store'])->name('Electricstore');
    Route::delete('datakaryawan/electric/destroy/{id}', [ElectricController::class, 'destroy'])->name('Electricdestroy');
    Route::post('Electric/{id}/reset', [ElectricController::class, 'reset'])->name('Electricreset');
    Route::get('datakaryawan/electric/edit/{id}', [ElectricController::class, 'edit'])->name('Electricedit');
    Route::post('datakaryawan/electric/update/{id}', [ElectricController::class, 'update'])->name('Electricupdate');
    Route::get('datakaryawan/electric/input', [ElectricController::class, 'input'])->name('inputelectric');
    Route::put('electrics/update-all', [ElectricController::class, 'updateAll'])->name('electrics.updateAll');
    Route::post('/electric/reset-all', [ElectricController::class, 'resetAllPenilaian'])->name('electric.reset.all');
    Route::post('/electric/simpan-riwayat', [ElectricController::class, 'simpanRiwayatAll'])->name('electric.simpanRiwayat.all');
    //Produksi
    Route::get('datakaryawan/produksi', [ProduksiController::class, 'produksi'])->name('Produksi');
    Route::get('datakaryawan/produksi/create', [ProduksiController::class, 'create'])->name('Produksicreate');
    Route::post('datakaryawan/produksi/store', [ProduksiController::class, 'store'])->name('Produksistore');
    Route::delete('datakaryawan/produksi/destroy/{id}', [ProduksiController::class, 'destroy'])->name('Produksidestroy');
    Route::post('Produksi/{id}/reset', [ProduksiController::class, 'reset'])->name('Produksireset');
    Route::get('datakaryawan/produksi/edit/{id}', [ProduksiController::class, 'edit'])->name('Produksiedit');
    Route::post('datakaryawan/produksi/update/{id}', [ProduksiController::class, 'update'])->name('Produksiupdate');
    Route::get('datakaryawan/produksi/input', [ProduksiController::class, 'input'])->name('inputproduksi');
    Route::put('produksi/update-all', [ProduksiController::class, 'updateAll'])->name('produksi.updateAll');
    Route::post('/produksi/reset-all', [ProduksiController::class, 'resetAllPenilaian'])->name('produksi.reset.all');
    Route::post('/produksi/simpan-riwayat/all', [ProduksiController::class, 'simpanRiwayatAll'])->name('produksi.simpanRiwayat.all');
    //Logistic
    Route::get('datakaryawan/logistic', [LogisticController::class, 'logistic'])->name('Logistic');
    Route::get('datakaryawan/logistic/create', [LogisticController::class, 'create'])->name('Logisticcreate');
    Route::post('datakaryawan/logistic/store', [LogisticController::class, 'store'])->name('Logisticstore');
    Route::delete('datakaryawan/logistic/destroy/{id}', [LogisticController::class, 'destroy'])->name('Logisticdestroy');
    Route::post('Logistic/{id}/reset', [LogisticController::class, 'reset'])->name('Logisticreset');
    Route::get('datakaryawan/logistic/edit/{id}', [LogisticController::class, 'edit'])->name('Logisticedit');
    Route::post('datakaryawanlogistic/update/{id}', [LogisticController::class, 'update'])->name('Logisticupdate');
    Route::get('datakaryawan/logistic/input', [LogisticController::class, 'input'])->name('inputlogistic');
    Route::put('logistic/update-all', [LogisticController::class, 'updateAll'])->name('logistic.updateAll');
    Route::post('/logistic/reset-all', [LogisticController::class, 'resetAllPenilaian'])->name('logistic.reset.all');
    Route::post('/logistic/simpan-riwayat/all', [LogisticController::class, 'simpanRiwayatAll'])->name('logistic.simpanRiwayat.all');

});