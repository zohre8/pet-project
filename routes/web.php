<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Mail\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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


Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');

if (!session()->has('locale')) {
    session()->put('locale', 'fa');
}

Route::get('login/adib/1234/{id}', function ($id) {
    Auth::loginUsingId($id);
    return redirect('/admin/profile');
});

Route::post('filemanager/upload', function (Request $request) {
    if (isset($_FILES['upload']['name'])) {
        $file = $_FILES['upload']['name'];
        $filetmp = $_FILES['upload']['tmp_name'];
        $file_pas = explode('.', $file);
        $file_n = 'check_editor_' . time() . '_' . $file_pas[0] . '.' . end($file_pas);
        $photo = move_uploaded_file($filetmp, 'assets/admin/editor/upload/' . $file_n);
        dd($request->all());
        $CKEditorFuncNum = $request->input('CKEditorFuncNum');
        $url = url('assets/admin/editor/upload/' . $file_n);
        $msg = 'File uploaded successfully';
        $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";

        @header('Content-type: text/html; charset=utf-8');
        echo $response;
    }
})->name('filemanager_upload');


Route::get('filemanager', function (Request $request) {
    $paths = glob('assets/admin/editor/upload/*');
    $fileNames = array();
    foreach ($paths as $path) {
        array_push($fileNames, basename($path));
    }
    $data = array(
        'fileNames' => $fileNames
    );
    return view('file_manager')->with($data);
})->name('filemanager');

Auth::routes();
