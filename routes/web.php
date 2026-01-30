<?php

use App\Http\Controllers\Medical\PatientController;
use App\Http\Controllers\Medical\MedicalRecordController;
use App\Http\Controllers\Medical\ShiftController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
// QR Code Chat Access (Public)
Route::get('/qr/{code}', [ChatController::class, 'accessViaQR'])->name('qr.access');
Route::get('/chat/patient/{token}', [ChatController::class, 'patientChat'])->name('chat.patient');

// Protected Routes
Route::middleware(['auth', 'require.shift'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Chat Routes for Staff
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/dashboard', [ChatController::class, 'staffDashboard'])->name('staff-dashboard');
        Route::get('/{chatRoom}', [ChatController::class, 'staffChat'])->name('staff');
        Route::post('/{chatRoom}/assign-to-me', [ChatController::class, 'assignToMe'])->name('assign');
        Route::post('/{chatRoom}/end', [ChatController::class, 'endChat'])->name('end');
        Route::get('/waiting-count', function() {
            return response()->json([
                'count' => \App\Models\ChatRoom::where('status', 'waiting')->count()
            ]);
        });
    });

    // Chat API Routes (for both patient and staff)
    Route::post('/chat/{chatRoom}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/{chatRoom}/messages', [ChatController::class, 'getMessages'])->name('chat.messages');

    // Patient Management (Medical Staff)
    Route::middleware(['permission:medical'])->group(function () {
        Route::resource('patients', PatientController::class);
        Route::get('/patients/{patient}/wristband', [PatientController::class, 'generateWristband'])
            ->name('patients.wristband');
        
        // QR Code Access for Medical Staff
        Route::get('/patients/qr/{code}', [PatientController::class, 'qrAccess'])
            ->name('patients.qr-access');
        Route::post('/patients/{patient}/quick-actions', [PatientController::class, 'quickActions'])
            ->name('patients.quick-actions');

        // Medical Records
        Route::resource('patients.records', MedicalRecordController::class)
            ->except(['index', 'show']);
    });

    // Emergency Routes
    Route::post('/emergency/report', [App\Http\Controllers\EmergencyController::class, 'report'])
        ->name('emergency.report');

    // Notification Routes
    Route::post('/notifications/{notification}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::get('/notifications/unread', [App\Http\Controllers\NotificationController::class, 'getUnread'])
        ->name('notifications.unread');

    // Admin Routes
    Route::middleware(['permission:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::post('/work-report', [App\Http\Controllers\Admin\ReportController::class, 'workReport'])
            ->name('work-report');
    });
});

// Shift Management Routes (Special handling for medical staff)
Route::middleware(['auth'])->group(function () {
    // Force start route (accessible without active shift)
    Route::get('/shifts/force-start', [ShiftController::class, 'forceStart'])->name('shifts.force-start');
    Route::post('/shifts/force-end', [ShiftController::class, 'forceEnd'])->name('shifts.force-end');
    
    // Regular shift routes (require active shift for medical staff)
    Route::middleware(['require.shift'])->group(function () {
        Route::resource('shifts', ShiftController::class)->except(['edit', 'update', 'destroy']);
        Route::post('/shifts/{shift}/end', [ShiftController::class, 'endShift'])
            ->name('shifts.end');
    });
    
    // Shift status check (AJAX)
    Route::get('/shifts/check-status', [ShiftController::class, 'checkShiftStatus'])
        ->name('shifts.check-status');
});

// QR Code Access Route (API-like)
Route::get('/patient/access/{code}', [PatientController::class, 'accessByQR'])
    ->name('patient.access');
