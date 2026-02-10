<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\RoomListingController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\AdminRoomApprovalController;
use App\Http\Controllers\Admin\FeeController;
use App\Http\Controllers\Admin\LeaveApprovalController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Staff\AttendanceController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\FeeController as StudentFee;
use App\Http\Controllers\Student\LeaveController;
use App\Http\Controllers\Student\StudentRoomController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\AuthController;
/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/



Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginpost'])->name('login.post');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registersave'])->name('registersave');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route::prefix('admin')->name('admin.')->group(function () {

//    Route::get('/login', [AdminAuthController::class, 'showLogin'])
//         ->name('login');

//     Route::post('/login', [AdminAuthController::class, 'login'])
//         ->name('login.submit');

//     Route::middleware('auth:admin')->group(function () {

//         Route::get('/dashboard', function () {
//             return view('admin.dashboard');
//         })->name('dashboard');

//     Route::post('/logout', [AdminAuthController::class, 'logout'])
//             ->name('logout');
//         // Route::get('/dashboard', fn() => view('admin.index'))->name('dashboard');
//     });
// });

/*
|--------------------------------------------------------------------------
| EMAIL VERIFICATION ROUTES
|--------------------------------------------------------------------------
*/


// 📩 Show verification notice (requires login)
Route::middleware('auth')->get('/email/verify', function () {
    return view('auth.verify-email');
})->name('verification.notice');

// ✅ VERIFY EMAIL (❌ NO auth middleware here)
Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {

    // 🔐 Validate signed URL
    if (! URL::hasValidSignature($request)) {
        abort(403, 'Invalid or expired verification link.');
    }

    $user = User::findOrFail($id);

    // 🔎 Validate hash
    if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
        abort(403, 'Invalid verification hash.');
    }

    // ✅ Verify email if not already verified
    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect()->route('login')
        ->with('success', 'Email verified successfully! Please login.');

})
->middleware('throttle:6,1')
->name('verification.verify');

// 🔁 Resend verification (requires login)
Route::middleware('auth')->post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware('throttle:6,1')->name('verification.send');

    //  return redirect()->route('login');


/*
|--------------------------------------------------------------------------
| HOME (VERIFIED USERS ONLY)
|--------------------------------------------------------------------------
*/

 Route::get('/', [HomeController::class, 'index'])->name('home');
   Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {

  
//    Route::get('/rooms/{room}', [HomeController::class, 'show'])->name('rooms.show');

   

   Route::get('/rooms', [RoomListingController::class, 'index'])->name('rooms.list');
   Route::get('/rooms/{room}', [RoomListingController::class, 'show'])
            ->name('rooms.show');

    // Route::get('/student/details', [DashboardController::class, 'details'])->name('student.details');
    // Route::post('/student/details', [DashboardController::class, 'storeDetails'])->name('student.details.store');

   
    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */

//    Route::get('/admin/dashboard', function () {
//     return view('admin.index');
// })->middleware(['auth', 'active', 'role:admin'])->name('admin.dashboard');


  Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login (PUBLIC)
    Route::get('/login', [AdminAuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'authenticate'])
        ->name('login.submit');

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::post('/logout', [AdminAuthController::class, 'logout'])
            ->name('logout');

         Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

        
          Route::get('/rooms', [RoomController::class, 'index'])
        ->name('rooms.index');
        
        Route::get('/staffs', [StaffController::class, 'index'])
        ->name('staff.index');

         Route::get('/fees', [FeeController::class, 'index'])
        ->name('fees.index');

         Route::get('/leaves', [LeaveApprovalController::class, 'index'])
        ->name('leaves.index');
         Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

         Route::resource('categories', CategoryController::class);

         Route::resource('rooms', RoomController::class);

            Route::get('/room-requests', [AdminRoomApprovalController::class, 'index'])
                ->name('rooms.requests');

            Route::put('/room-requests/{assignment}/approve',
                [AdminRoomApprovalController::class, 'approve'])
                ->name('rooms.approve');

            Route::put('/room-requests/{assignment}/reject',
                [AdminRoomApprovalController::class, 'reject'])
                ->name('rooms.reject');
    });

        });
    });

    /*
    |--------------------------------------------------------------------------
    | STAFF ROUTES
    |--------------------------------------------------------------------------
    */

    
    Route::prefix('staff')
        ->name('staff.')
        ->middleware(['auth', 'verified', 'role:staff'])
        ->group(function () {

            Route::get('/dashboard', [StaffDashboard::class, 'index'])
                ->name('dashboard');

            Route::get('/attendance', [AttendanceController::class, 'index'])
                ->name('attendance.index');

            Route::post('/attendance', [AttendanceController::class, 'store'])
                ->name('attendance.store');
        });

    /*
    |--------------------------------------------------------------------------
    | STUDENT ROUTES
    |--------------------------------------------------------------------------
    */

   

    Route::prefix('student')
        ->name('student.')
        ->middleware(['auth', 'verified', 'role:student'])
        ->group(function () {

            Route::get('/dashboard', [StudentDashboard::class, 'index'])
                ->name('dashboard');

            Route::get('/fees', [StudentFee::class, 'index'])
                ->name('fees.index');

            Route::post('/fees/{fee}/pay', [StudentFee::class, 'pay'])
                ->name('fees.pay');

            Route::get('/leaves', [LeaveController::class, 'index'])
                ->name('leaves.index');

            Route::get('/leaves/create', [LeaveController::class, 'create'])
                ->name('leaves.create');

            Route::post('/leaves', [LeaveController::class, 'store'])
                ->name('leaves.store');

             Route::get('/rooms', [StudentRoomController::class, 'index'])
            ->name('rooms.index');

            Route::get('/rooms/{id}', [RoomListingController::class, 'show'])
            ->name('rooms.show');

            // Route::post('/student/rooms/start-apply/{room}',[StudentRoomController::class, 'startApply'])
            // ->name('student.rooms.startApply');

            Route::post('/student/rooms/apply/{room}',[StudentRoomController::class, 'apply'])
            ->name('student.rooms.apply');

            // Route::post('/student/rooms/start-apply/{room}',[StudentRoomController::class, 'startApply'])
            // ->name('student.rooms.startApply');


        });

       Route::middleware(['auth', 'verified'])->group(function () {

            Route::get('/student/register/{room}', 
                [ProfileController::class, 'create']
            )->name('student.profile.create');

            Route::post('/student/register/{room}', 
                [ProfileController::class, 'store']
            )->name('student.profile.store');

            Route::post('/student/rooms/start-apply/{room}',[StudentRoomController::class, 'startApply'])
            ->name('student.rooms.startApply');

});
 
// });

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    abort(404);
});
