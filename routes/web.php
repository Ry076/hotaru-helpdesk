<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Models\Ticket;


// ==========================================
// AUTHENTICATION
// ==========================================

// Halaman utama menampilkan login
Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

// Halaman registrasi
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Memproses registrasi
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Memproses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// PROFILE
// ==========================================

// Halaman Ganti Password
Route::get('/profile/change-password', [ProfileController::class, 'editPassword'])
    ->middleware('auth')
    ->name('profile.password.edit');

// Proses Ganti Password
Route::put('/profile/change-password', [ProfileController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('profile.password.update');


// ==========================================
// DASHBOARD
// ==========================================

Route::get('/dashboard', function () {

    $user = auth()->user();

    $query = Ticket::query();

    // Filter tiket berdasarkan role
    if ($user->role === 'staff') {
        $query->where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
                ->orWhereHas('assignments', function ($assignmentQuery) use ($user) {
                    $assignmentQuery->where('staff_id', $user->id);
                });
        });

    } elseif ($user->role === 'user') {
        $query->where('user_id', $user->id);

    } elseif ($user->role !== 'admin') {
        abort(403);
    }

    // Menghitung statistik tiket
    $stats = [
        'total' => (clone $query)->count(),
        'open' => (clone $query)->where('status', 'open')->count(),
        'pending' => (clone $query)->where('status', 'pending')->count(),
        'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
        'resolved' => (clone $query)->where('status', 'resolved')->count(),
        'closed' => (clone $query)->where('status', 'closed')->count(),
    ];

    // Mengambil lima tiket terbaru
    $recentTickets = (clone $query)
        ->with(['user', 'category', 'priority'])
        ->latest()
        ->take(5)
        ->get();

    return match ($user->role) {
        'admin' => view('dashboards.admin', compact('stats', 'recentTickets')),
        'staff' => view('dashboards.staff', compact('stats', 'recentTickets')),
        'user' => view('dashboards.user', compact('stats', 'recentTickets')),
        default => abort(403),
    };

})->middleware('auth')->name('dashboard');


// ==========================================
// USER MANAGEMENT (ADMIN)
// ==========================================

Route::middleware('auth')->prefix('users')->name('users.')->group(function () {

    // Menampilkan seluruh pengguna
    Route::get('/', [UserController::class, 'index'])
        ->name('index');

    // Menampilkan formulir edit pengguna
    Route::get('/{user}/edit', [UserController::class, 'edit'])
        ->name('edit');

    // Memproses perubahan data pengguna
    Route::put('/{user}', [UserController::class, 'update'])
        ->name('update');

    // Menghapus akun pengguna
    Route::delete('/{user}', [UserController::class, 'destroy'])
        ->name('destroy');

});


// ==========================================
// STAFF MANAGEMENT (ADMIN)
// ==========================================

Route::middleware('auth')->prefix('staff')->name('staff.')->group(function () {

    // Menampilkan daftar khusus petugas
    Route::get('/', [UserController::class, 'staffIndex'])
        ->name('index');

    // Halaman tambah petugas
    Route::get('/create', [UserController::class, 'staffCreate'])
        ->name('create');

    // Memproses pembuatan akun petugas
    Route::post('/', [UserController::class, 'staffStore'])
        ->name('store');

});


// ==========================================
// CATEGORY MANAGEMENT (ADMIN)
// ==========================================

Route::middleware('auth')->prefix('categories')->name('categories.')->group(function () {

    // Menampilkan seluruh kategori
    Route::get('/', [CategoryController::class, 'index'])
        ->name('index');

    // Halaman tambah kategori
    Route::get('/create', [CategoryController::class, 'create'])
        ->name('create');

    // Menyimpan kategori baru
    Route::post('/', [CategoryController::class, 'store'])
        ->name('store');

    // Halaman edit kategori
    Route::get('/{category}/edit', [CategoryController::class, 'edit'])
        ->name('edit');

    // Menyimpan perubahan kategori
    Route::put('/{category}', [CategoryController::class, 'update'])
        ->name('update');

    // Mengaktifkan atau menonaktifkan kategori
    Route::patch('/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])
        ->name('toggle-status');

    // Menghapus kategori
    Route::delete('/{category}', [CategoryController::class, 'destroy'])
        ->name('destroy');

});


// ==========================================
// TICKET MANAGEMENT
// ==========================================

// Halaman daftar tiket
Route::get('/tickets', [TicketController::class, 'index'])
    ->middleware('auth')
    ->name('tickets.index');

// Halaman buat tiket
Route::get('/tickets/create', [TicketController::class, 'create'])
    ->middleware('auth')
    ->name('tickets.create');

// Proses penyimpanan tiket
Route::post('/tickets', [TicketController::class, 'store'])
    ->middleware('auth')
    ->name('tickets.store');

// Proses penugasan Staff dan prioritas oleh Admin
Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign'])
    ->middleware('auth')
    ->name('tickets.assign');

// Proses perubahan status tiket
Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])
    ->middleware('auth')
    ->name('tickets.status.update');

// Proses pengiriman balasan tiket
Route::post('/tickets/{ticket}/replies', [TicketController::class, 'storeReply'])
    ->middleware('auth')
    ->name('tickets.replies.store');

// Proses penghapusan tiket (khusus Admin)
Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])
    ->middleware('auth')
    ->name('tickets.destroy');

// Halaman detail tiket
Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->middleware('auth')
    ->name('tickets.show');