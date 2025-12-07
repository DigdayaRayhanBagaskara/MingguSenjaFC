<?php

use App\Http\Controllers\admin\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;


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



Route::get('/',  'DashboardController@login');
Route::get('/lobby',  'HomeController@lobby');

Route::get('/contact_person', function () {
    return view('auth.contact_person');
});


Route::prefix('admin')
    ->namespace('admin')
    ->middleware(['auth','admin'])
    ->group(function(){

        //Dashboard
        Route::get('/', 'DashboardController@dashboard');

        //Partisipasi Member
        Route::resource('/partisipasi_member', 'PartisipasiMemberController');
        Route::get('/cetak_partisipasimember', 'PartisipasiMemberController@cetak');

        //Jadwal Fun Football
        Route::resource('/jadwal_funfootball', 'JadwalFunFootballController');
        Route::get('/team_posisi/{team_posisi}', 'JadwalFunFootballController@read');
        Route::get('/cetak_jadwalfunfootball', 'JadwalFunFootballController@cetak');
        Route::patch('/kick_off/{jadwal_funfootball}', 'JadwalFunFootballController@kick_off');
        Route::delete('/jadwalfunfootball/{jadwalFunFootball}', 'JadwalFunFootballController@destroy');
        Route::get('/edit_jadwalfunfootball/{jadwalFunFootball}', 'JadwalFunFootballController@edit');
        Route::patch('/jadwalfunfootball/update/{jadwal_funfootball}', 'JadwalFunFootballController@update');

        //Scorer
        Route::resource('/scorer', 'ScorerController');
        
        
        //Data Master - Data Member
        Route::resource('/data_member', 'DataMemberController');
        Route::delete('/datamember/{user}', 'DataMemberController@destroy');
        Route::get('/edit_datamember/{user}', 'DataMemberController@edit');
        Route::get('/cetak_datamember', 'DataMemberController@cetak');
        Route::patch('/edit_datamember/update/{user}', 'DataMemberController@update');

            //Data Member - Aktivasi
            Route::patch('/aktivasi/data_member/{user}', 'DataMemberController@aktivasi');

        //Data Master - Data Admin
        Route::resource('/data_admin', 'DataAdminController');
        Route::delete('/dataadmin/{user}', 'DataAdminController@destroy');
        Route::get('/edit_dataadmin/{user}', 'DataAdminController@edit');
        Route::get('/cetak_dataadmin', 'DataAdminController@cetak');
        Route::patch('/edit_dataadmin/update/{user}', 'DataAdminController@update');
            
            //Data Admin - Aktivasi
            Route::patch('/aktivasi/data_admin/{user}', 'DataAdminController@aktivasi');

        //History Pertandingan
        Route::resource('/history_pertandingan', 'HistoryPertandinganController');
        Route::get('/cetak_historypertandingan', 'HistoryPertandinganController@cetak');

        //Pengaturan

            //Pengaturan - Data Team
            Route::resource('/data_team', 'DataTeamController');
            Route::patch('/posisi/{posisi}', 'DataTeamController@posisi');

            //Pengaturan - Data Lapangan
            Route::resource('/data_lapangan', 'DataLapanganController');

            //Pengaturan - Data Waktu
            Route::resource('/data_waktu', 'DataWaktuController');

            //Pengaturan - Data Wasit
            Route::resource('/data_wasit', 'DataWasitController');

        // Route::get('/profile', 'UsersController@profile');
        
        // Route::get('/user/cetak', 'UsersController@cetak');

        // ajax
        Route::get('/ajaxget', 'JadwalFunFootballController@ajaxget');
        Route::get('/partisipasiajax', 'PartisipasiMemberController@ajaxget');
        Route::get('/dashboardadminajax', 'DashboardController@ajaxget');
        Route::get('/datamemberajax', 'DataMemberController@ajaxget');
        
    });
    
Route::get('/loginajax', 'DashboardController@ajaxget');

Route::prefix('member')
    ->namespace('member')
    ->middleware(['auth','member'])
    ->group(function(){

        //Dashboard
        Route::get('/', 'DashboardController@dashboard');

        //Profile Member
        Route::resource('/profile_member', 'ProfileController');

        //Partisipasi Member
        Route::resource('/partisipasi_member', 'PartisipasiMemberController');

        Route::get('/team_posisi/{team_posisi}', 'JadwalFunFootballController@edit');
        Route::patch('/team_posisi/update/{team_posisi}', 'JadwalFunFootballController@update');

        //Jadwal Fun Football
        Route::resource('/jadwal_funfootball', 'JadwalFunFootballController');
        
        
        //History Pertandingan
        Route::get('/history_pertandingan', 'JadwalFunFootballController@history');
    });


Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
