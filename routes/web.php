<?php

use App\Http\Controllers\Admincontroller;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ReviewerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('login');
});
Route::get('/register', function () {
    return view('register');
});
Route::post('/register',[authcontroller::class,'register']);
Route::post('/login',[authcontroller::class,'login']);
Route::get('/logout',[authcontroller::class,'logout']);
Route::get('/dashboard', function () {
    return view('layout');
});

Route::group(['middleware' => 'admin'], function (){

// indicator
  Route::get('admin/dashboard', [Admincontroller::class, 'dashboard']);
  Route::get('admin/indicator/list', [Admincontroller::class, 'view']);
  Route::get('admin/indicator/view/{id}', [Admincontroller::class, 'viewdetails']);
  Route::get('admin/indicator/add', [Admincontroller::class, 'add']);
  Route::post('admin/indicator/create', [Admincontroller::class, 'create']);
  Route::get('admin/indicator/edit/{id}', [Admincontroller::class, 'edit']);
  Route::post('admin/indicator/edit/{id}', [Admincontroller::class, 'update']);
  Route::get('admin/indicator/assign_owner/{id}', [Admincontroller::class, 'assign_owner']);
  Route::post('admin/indicator/assign_owner/{id}', [Admincontroller::class, 'update_owner']);
  Route::get('admin/indicator/assign_reviewer/{id}', [Admincontroller::class, 'assign_reviewer']);
  Route::post('admin/indicator/assign_reviewer/{id}', [Admincontroller::class, 'update_reviewer']);

  Route::get('admin/indicator/documents/download/{id}', [OwnerController::class, 'downloadDocument']);

  Route::get('admin/indicator_is_progress/list', [Admincontroller::class, 'is_progress']);
  Route::get('admin/indicator_not_started/list', [Admincontroller::class, 'not_started']);
  Route::get('admin/indicator_completed/list', [Admincontroller::class, 'is_completed']);
  Route::get('admin/indicator_under_review/list', [Admincontroller::class, 'is_under_review']);
  Route::get('admin/indicator_approved/list', [Admincontroller::class, 'is_approved']);
  Route::get('admin/indicator_rejected/list', [Admincontroller::class, 'is_reject']);
  Route::get('admin/indicator_deadline/list', [Admincontroller::class, 'deadline']);
  Route::get('admin/indicator_expired/list', [Admincontroller::class, 'expired']);

  Route::post('admin/indicator/edit_notes/{id}', [Admincontroller::class, 'edit_details']);
  Route::delete('admin/indicator/document/{id}', [OwnerController::class, 'deleteDocument']);
  Route::get('admin/indicator/documents/download/{id}', [OwnerController::class, 'downloadDocument']);
  Route::post('admin/indicator/documents/upload/{id}', [Admincontroller::class, 'updatefile']);


  // users
  Route::get('admin/users/list', [UserController::class, 'view_users']);
  Route::get('admin/users/add', [UserController::class, 'add_user']);
  Route::post('admin/users/create', [UserController::class, 'create_user']);
  Route::get('admin/users/view/{id}', [UserController::class, 'view_user']);
  Route::get('admin/users/edit/{id}', [UserController::class, 'edit_user']);
  Route::post('admin/users/edit/{id}', [UserController::class, 'update_user']);
  Route::get('admin/users/assign_role/{id}', [UserController::class, 'view_users']);

});

Route::group(['middleware' => 'owner'], function (){

  Route::get('owner/dashboard', [OwnerController::class, 'dashboard']);
  Route::get('owner/indicator/list', [OwnerController::class, 'all_indicator']);
  Route::get('owner/indicator/view/{id}', [Admincontroller::class, 'viewdetails']);
  Route::get('owner/indicator/edit/{id}', [OwnerController::class, 'edit_indicator']);
  Route::post('owner/indicator/documents/upload/{id}', [OwnerController::class, 'uploadDocuments']);
  Route::get('owner/indicator/documents/download/{id}', [OwnerController::class, 'downloadDocument']);
  Route::delete('owner/indicator/document/{id}', [OwnerController::class, 'deleteDocument']);
  Route::post('owner/indicator/mark-completed/{id}', [OwnerController::class, 'markCompleted']);


  // assign new indicator
  Route::get('owner/new_assign/indicator', [OwnerController::class, 'select_indicator']);
  Route::get('owner/new_assign/{id}', [OwnerController::class, 'assign_indicator']);

  // progress indicator
  Route::get('owner/progress_indicator/list', [OwnerController::class, 'progress_indicator']);
  Route::get('owner/progress_indicator/edit/{id}', [OwnerController::class, 'edit_indicator']);

  // review indicator
  Route::get('owner/review_indicator/list', [OwnerController::class, 'under_review_indicator']);

  // completed indicator
  Route::get('owner/completed_indicator/list', [OwnerController::class, 'completed_indicator_indicator']);

// expired indicator
  Route::get('owner/expired_indicator/list', [OwnerController::class, 'expired_indicator']);

  // deadline
  Route::get('owner/indicator_deadline/list', [OwnerController::class, 'deadline']);

}
);

// Role Reviewer

Route::group(['middleware' => 'reviewer'], function (){

  Route::get('reviewer/dashboard', [ReviewerController::class, 'dashboard']);
  Route::get('reviewer/indicator/list', [ReviewerController::class, 'all_indicator']);
  Route::get('reviewer/indicator/view/{id}', [Admincontroller::class, 'viewdetails']);
  Route::post('reviewer/indicator/edit/{id}', [Admincontroller::class, 'edit_details']);
  Route::get('reviewer/approved_indicator/list', [ReviewerController::class, 'approved_indicator']);
  Route::get('reviewer/rejected_indicator/list', [ReviewerController::class, 'rejected_indicator']);
  Route::get('reviewer/indicator/documents/download/{id}', [OwnerController::class, 'downloadDocument']);
  Route::delete('reviewer/indicator/document/{id}', [OwnerController::class, 'deleteDocument']);
  Route::get('reviewer/indicator_deadline/list', [ReviewerController::class, 'deadline']);
  Route::get('reviewer/indicator_expired/list', [ReviewerController::class, 'expired']);
  Route::get('reviewer/indicator_under_review/list', [ReviewerController::class, 'under_review']);
  Route::get('reviewer/indicator_is_started/list', [ReviewerController::class, 'is_started']);
}
);
