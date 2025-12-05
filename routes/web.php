<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AlimentacionWebController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EspecieWebController;
use App\Http\Controllers\EstanqueWebController;
use App\Http\Controllers\LoteWebController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');

Route::post('/login', function () {
    $credentials = request()->only('email', 'password');
    \Log::info('Login attempt for email: ' . $credentials['email']);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        if (!in_array($user->role, ['admin', 'user'])) {
            Auth::logout();
            \Log::warning('Login blocked for user: ' . $user->email . ' - invalid role: ' . $user->role);
            return back()->withErrors(['email' => 'Cuenta no autorizada']);
        }
        // Check for other active sessions
        $activeSessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('last_activity', '>', now()->subMinutes(config('session.lifetime'))->timestamp)
            ->count();
        if ($activeSessions > 1) {
            \Log::warning('Multiple active sessions detected for user: ' . $user->email . ' - sessions: ' . $activeSessions);
        }
        \Log::info('Login successful for user: ' . $user->email . ', role: ' . $user->role . ', active sessions: ' . $activeSessions);
        request()->session()->regenerate();
        \Log::info('Session regenerated after login');
        return redirect()->route('dashboard');
    }

    \Log::warning('Login failed for email: ' . $credentials['email']);
    return back()->withErrors(['email' => 'Credenciales inválidas']);
})->name('login.post')->middleware('guest');

Route::post('/logout', function () {
    \Log::info('Logout initiated for user: ' . (Auth::check() ? Auth::user()->email : 'No user'));
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    \Log::info('Session invalidated and token regenerated after logout');
    return redirect()->route('login');
})->name('logout')->middleware('auth');

Route::get('/dashboard', [DashboardController::class, 'webIndex'])->name('dashboard')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('estanques', EstanqueWebController::class);
    Route::resource('especies', EspecieWebController::class);
    Route::resource('lotes', LoteWebController::class);
    Route::resource('alimentaciones', AlimentacionWebController::class);

    // Reportes
    Route::get('reports/estanques/pdf', [ReportController::class, 'exportEstanquesPdf'])->name('reports.estanques.pdf');
    Route::get('reports/estanques/excel', [ReportController::class, 'exportEstanquesExcel'])->name('reports.estanques.excel');
    Route::get('reports/especies/pdf', [ReportController::class, 'exportEspeciesPdf'])->name('reports.especies.pdf');
    Route::get('reports/especies/excel', [ReportController::class, 'exportEspeciesExcel'])->name('reports.especies.excel');
    Route::get('reports/lotes/pdf', [ReportController::class, 'exportLotesPdf'])->name('reports.lotes.pdf');
    Route::get('reports/lotes/excel', [ReportController::class, 'exportLotesExcel'])->name('reports.lotes.excel');
    Route::get('reports/sensores/pdf', [ReportController::class, 'exportSensoresPdf'])->name('reports.sensores.pdf');
    Route::get('reports/sensores/excel', [ReportController::class, 'exportSensoresExcel'])->name('reports.sensores.excel');
});
