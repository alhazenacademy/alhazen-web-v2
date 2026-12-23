<?php

use App\Http\Controllers\LandingController;
use App\Http\Controllers\ShortLinkController;
use App\Http\Controllers\ToolsController;
use App\Http\Controllers\TrialClassController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/kursus-coding-anak', [LandingController::class, 'kursus_coding_anak'])->name('kursus-coding-anak');
Route::get('/kursus-roblox', [LandingController::class, 'kursus_roblox'])->name('kursus-roblox');
Route::get('/kursus-blender', [LandingController::class, 'kursus_blender'])->name('kursus-blender');
Route::get('/kursus-python', [LandingController::class, 'kursus_python'])->name('kursus-python');
Route::get('/kursus-php', [LandingController::class, 'kursus_php'])->name('kursus-php');
Route::get('/kursus-front-end', [LandingController::class, 'kursus_front_end'])->name('kursus-front-end');
Route::get('/program', [LandingController::class, 'program'])->name('program');
Route::get('/tentang-kami', [LandingController::class, 'about'])->name('about');
Route::get('/artikel', [LandingController::class, 'article'])->name('artikel');
Route::get('/category/{slug}', [LandingController::class, 'category'])->name('category.show');
Route::get('/holiday-program', [LandingController::class, 'holiday_program'])->name('holiday-program');
Route::get('/event', [LandingController::class, 'event'])->name('event');
Route::get('/katalog', action: [LandingController::class, 'katalog'])->name('katalog');
Route::get('/kelasgratis', [TrialClassController::class, 'index'])->name('trial');
Route::get('/thank-you', [TrialClassController::class, 'thank_you'])->name('trial.thank_you');
Route::post('/trial', [TrialClassController::class, 'store'])->name('trial.store');
Route::post('/leads', [TrialClassController::class, 'storeLead'])->name('leads.store');
Route::get('/lokasi', [LandingController::class, 'lokasi'])->name('lokasi');
Route::get('/goes-to-school', [LandingController::class, 'goes_to_school'])->name('goes-to-school');
Route::get('/kompetisi/alhazen-hackathon', [LandingController::class, 'alhazen_hackathon'])->name('alhazen-hackathon');

/** EVENT */
Route::prefix('event')->group(function () {
    Route::get('/ngabuburit-class', [LandingController::class, 'ramadhan_technoclass'])->name('ramadhan-technoclass');
    // Route::get('/alhazen-tech-sprint', [LandingController::class, 'event_alhazen_tech_sprint'])->name('alhazen-tech-sprint');
    // Route::get('/mini-bootcamp-2026', [LandingController::class, 'event_mini_bootcamp_2026'])->name('mini-bootcamp-2026');
    Route::get('/starter-project', [LandingController::class, 'event_starter_project'])->name('starter-project');
    Route::get('/master-gpt', [LandingController::class, 'event_master_gpt'])->name('master-gpt');
    Route::get('/master-gemini', [LandingController::class, 'event_master_gemini'])->name('master-gemini');
    Route::get('/coding-experience', [LandingController::class, 'coding_experience'])->name('coding-experience');
    Route::get('/coding-experience/preview/lari-ke-sekolah', function () {
        return view('pages.event.coding_experience_class.preview.lari-ke-sekolah');
    })->name('coding-experience.preview.lari-ke-sekolah');
    Route::get('/kelas-coding-roblox', [LandingController::class, 'kelas_group_promo'])->name('kelas-group-promo');
    Route::get('/holiday-bootcamp', [LandingController::class, 'holiday_bootcamp'])->name('holiday-bootcamp');
});

/** WEBINAR */
Route::prefix('webinar')->group(function () {
    Route::get('/didik-anak-era-ai', function () {
        return view('pages.event.webinar.mendidik-anak-ai');
    })->name('mendidik-anak-ai');
    Route::get('/didik-anak-era-ai/absensi', function () {
        return view('pages.event.webinar.mendidik-anak-ai-absensi');
    })->name('mendidik-anak-ai.absensi');
    Route::get('/santri-dan-teknologi', function () {
        return view('pages.event.webinar.santri-dan-teknologi');
    })->name('santri-dan-teknologi');
    Route::get('/kajian-madinahplus-minhaj', function () {
        return view('pages.event.webinar.kajian-madinahplus-minhaj');
    });
});

/** UJIAN */
Route::get('/ujian/kelas-6', function () {
    return view('pages.kurikulum.ujian.ujian-kelas-6');
});

/** RANDOM */
Route::get('/links', [LandingController::class, 'links'])->name('links');
// Route::get('/plus/program/ai-python-quickstart', function () {
//     return view('pages.random.aipythonquickstart');
// });
Route::get('/form-review-kelas', [LandingController::class, 'form_review_kelas']);
Route::get('/form-daftar-hadir-bimtek', function () {
    return view('pages.random.form_daftar_hadir_bimtek');
});
Route::get('/survey-academy', function () {
    return view('pages.random.survey-video');
});
Route::get('/daftar-hadir-pkl', function () {
    return view('pages.tools.absensi-pkl.absensi-pkl');
});

/** TOOLS */
Route::prefix('tools')->group(function () {
    Route::get('/ruang-tulis', [ToolsController::class, 'ruang_tulis'])->name('tools.ruang-tulis');
    Route::get('/quiz/pin', [ToolsController::class, 'quizPin'])->name('tools.quiz.pin');
    Route::post('/quiz/pin', [ToolsController::class, 'quizPinStore'])->name('tools.quiz.pin.store');
    Route::get('/quiz/create', [ToolsController::class, 'quizCreate'])->name('tools.quiz.create');
    Route::post('/quiz', [ToolsController::class, 'quizStore'])->name('tools.quiz.store');
    Route::get('/quiz/{slug}', [ToolsController::class, 'quizShow'])->name('tools.quiz.show');
    Route::post('/quiz/{slug}', [ToolsController::class, 'quizSubmit'])->middleware('throttle:10,1')->name('tools.quiz.submit');
    Route::get('/quiz/{slug}/hasil', [ToolsController::class, 'quizMonitor'])->name('tools.quiz.monitor');
    Route::get('/quiz/{slug}/export', [ToolsController::class, 'quizExport'])->name('tools.quiz.export');
    Route::post('/quiz/answers/{answer}/resync', [ToolsController::class, 'quizResync'])->name('tools.quiz.resync');
    Route::post('/quiz/{slug}/resync-all', [ToolsController::class, 'quizResyncAll'])->name('tools.quiz.resync_all');
    Route::delete('/quiz/answers/{answer}', [ToolsController::class, 'quizReset'])->name('tools.quiz.reset');
});
Route::get('/go/{slug}', [ShortLinkController::class, 'redirect']);

// Route::view('/pro', 'pro')->name('adult');

/** PREVIEW: dummy data (tanpa kirim) — buka http://localhost:8000/_preview/email/trial */
Route::get('/_preview/email/trial', [TrialClassController::class, 'testTrialToEmail']);

// wildcard
Route::get('/{slug}', [LandingController::class, 'articleShow'])->name('artikel.show');
