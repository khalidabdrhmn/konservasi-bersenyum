<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ManagementPeriodController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ProgramController as FrontendProgramController;
use App\Http\Controllers\Frontend\GalleryController as FrontendGalleryController;
use App\Http\Controllers\Frontend\PostController as FrontendPostController;
use Illuminate\Support\Facades\Response;
use App\Models\Program;
use App\Models\Gallery;
use App\Models\Post;
use App\Http\Controllers\Admin\PositionController;
use App\Http\Controllers\Admin\ProgramCategoryController;
use App\Http\Controllers\Admin\MemberAssignmentController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\ActivityLogController;

// ===================================
// ROUTE FRONTEND
// ===================================

Route::get('/', [HomeController::class, 'index'])
    ->name('frontend.home');

Route::get('/tentang-kami', [AboutController::class, 'index'])
    ->name('frontend.about');

Route::get('/program', [FrontendProgramController::class, 'index'])
    ->name('frontend.programs');

Route::get('/program/{program:slug}', [FrontendProgramController::class, 'show'])
    ->name('frontend.programs.show');

Route::get('/galeri', [FrontendGalleryController::class, 'index'])
    ->name('frontend.galleries');

Route::get('/galeri/{gallery:slug}', [FrontendGalleryController::class, 'show'])
    ->name('frontend.galleries.show');

Route::get('/kepengurusan', [\App\Http\Controllers\Frontend\KepengurusanController::class, 'index'])
    ->name('frontend.kepengurusan');

Route::get('/berita', [FrontendPostController::class, 'index'])
    ->name('frontend.posts');

Route::get('/berita/{post:slug}', [FrontendPostController::class, 'show'])
    ->name('frontend.posts.show');

Route::get('/kontak', [ContactController::class, 'index'])
    ->name('frontend.contact');

Route::post('/kontak', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('frontend.contact.store');


// ===================================
// ROUTE AUTENTIKASI
// ===================================

Route::get('/admin/login', [
    AuthController::class,
    'showLogin'
])->name('login');

Route::post('/admin/login', [
    AuthController::class,
    'login'
])->middleware('throttle:5,1')->name('login.process');


// ===================================
// ROUTE ADMINISTRATOR
// ===================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->middleware('permission:dashboard.view')->name('dashboard');


    // Statistik dashboard AJAX
    Route::get('/dashboard/statistics', [
        DashboardController::class,
        'statistics'
    ])->middleware('permission:dashboard.view')->name('dashboard.statistics');


    // Logout
    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');

    // Halaman Program
    Route::get('/programs', [ProgramController::class, 'index'])
         ->middleware('permission:programs.view')
         ->name('programs.index');

    // Mengambil data program AJAX
    Route::get('/programs/data', [ProgramController::class, 'data'])
        ->middleware('permission:programs.view')
        ->name('programs.data');

    // Tambah Program
    Route::post('/programs', [ProgramController::class, 'store'])
        ->middleware('permission:programs.create')
        ->name('programs.store');

    // Mengambil data untuk edit
    Route::get('/programs/{program}/edit', [ProgramController::class, 'edit'])
        ->middleware('permission:programs.update')
        ->name('programs.edit');

    // Update Program
    Route::put('/programs/{program}', [ProgramController::class, 'update'])
        ->middleware('permission:programs.update')
        ->name('programs.update');

    // Hapus Program
     Route::delete('/programs/{program}', [ProgramController::class, 'destroy'])
       ->middleware('permission:programs.delete')
       ->name('programs.destroy');
});

// ===================================
// ROUTE GALERI
// ===================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Halaman Galeri
    Route::get('/galleries', [GalleryController::class, 'index'])
         ->middleware('permission:galleries.view')
         ->name('galleries.index');

    // Mengambil data galeri AJAX
    Route::get('/galleries/data', [GalleryController::class, 'data'])
        ->middleware('permission:galleries.view')
        ->name('galleries.data');

    // Tambah Galeri
    Route::post('/galleries', [GalleryController::class, 'store'])
        ->middleware('permission:galleries.create')
        ->name('galleries.store');

    // Mengambil data untuk edit
    Route::get('/galleries/{gallery}/edit', [GalleryController::class, 'edit'])
        ->middleware('permission:galleries.update')
        ->name('galleries.edit');

    // Update Galeri
    Route::put('/galleries/{gallery}', [GalleryController::class, 'update'])
        ->middleware('permission:galleries.update')
        ->name('galleries.update');

    // Hapus Galeri
    Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy'])
        ->middleware('permission:galleries.delete')
        ->name('galleries.destroy');

    // ===================================
    // ROUTE PERIODE KEPENGURUSAN
    // ===================================

    Route::get('/management-periods', [ManagementPeriodController::class, 'index'])
        ->middleware('permission:periods.view')
        ->name('management-periods.index');

    Route::get('/management-periods/data', [ManagementPeriodController::class, 'data'])
        ->middleware('permission:periods.view')
        ->name('management-periods.data');

    Route::post('/management-periods', [ManagementPeriodController::class, 'store'])
        ->middleware('permission:periods.create')
        ->name('management-periods.store');

    Route::get('/management-periods/{managementPeriod}/edit', [ManagementPeriodController::class, 'edit'])
        ->middleware('permission:periods.update')
        ->name('management-periods.edit');

    Route::put('/management-periods/{managementPeriod}', [ManagementPeriodController::class, 'update'])
        ->middleware('permission:periods.update')
        ->name('management-periods.update');

    Route::delete('/management-periods/{managementPeriod}', [ManagementPeriodController::class, 'destroy'])
        ->middleware('permission:periods.archive')
        ->name('management-periods.destroy');

    // ===================================
    // ROUTE DIVISI
    // ===================================

    Route::get('/divisions', [DivisionController::class, 'index'])
        ->middleware('permission:divisions.view')
        ->name('divisions.index');

    Route::get('/divisions/data', [DivisionController::class, 'data'])
        ->middleware('permission:divisions.view')
        ->name('divisions.data');

    Route::post('/divisions', [DivisionController::class, 'store'])
        ->middleware('permission:divisions.create')
        ->name('divisions.store');

    Route::get('/divisions/{division}/edit', [DivisionController::class, 'edit'])
        ->middleware('permission:divisions.update')
        ->name('divisions.edit');

    Route::put('/divisions/{division}', [DivisionController::class, 'update'])
        ->middleware('permission:divisions.update')
        ->name('divisions.update');

    Route::delete('/divisions/{division}', [DivisionController::class, 'destroy'])
        ->middleware('permission:divisions.delete')
        ->name('divisions.destroy');

    // ===================================
    // ROUTE ANGGOTA KEPEENGURUSAN
    // ===================================

    Route::get('/members', [MemberController::class, 'index'])
        ->middleware('permission:members.view')
        ->name('members.index');

    Route::get('/members/data', [MemberController::class, 'data'])
        ->middleware('permission:members.view')
        ->name('members.data');

    Route::post('/members', [MemberController::class, 'store'])
        ->middleware('permission:members.create')
        ->name('members.store');

    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])
        ->middleware('permission:members.update')
        ->name('members.edit');

    Route::put('/members/{member}', [MemberController::class, 'update'])
        ->middleware('permission:members.update')
        ->name('members.update');

    Route::delete('/members/{member}', [MemberController::class, 'destroy'])
        ->middleware('permission:members.delete')
        ->name('members.destroy');

    // ===================================
    // ROUTE BERITA / POST
    // ===================================

    Route::get('/posts', [PostController::class, 'index'])
        ->middleware('permission:posts.view')
        ->name('posts.index');

    Route::get('/posts/data', [PostController::class, 'data'])
        ->middleware('permission:posts.view')
        ->name('posts.data');

    Route::post('/posts', [PostController::class, 'store'])
        ->middleware('permission:posts.create')
        ->name('posts.store');

    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])
        ->middleware('permission:posts.update')
        ->name('posts.edit');

    Route::put('/posts/{post}', [PostController::class, 'update'])
        ->middleware('permission:posts.update')
        ->name('posts.update');

    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
        ->middleware('permission:posts.delete')
        ->name('posts.destroy');

    // Jabatan dan kategori
    Route::get('/positions', [PositionController::class, 'index'])->middleware('permission:positions.view')->name('positions.index');
    Route::post('/positions', [PositionController::class, 'store'])->middleware('permission:positions.create')->name('positions.store');
    Route::put('/positions/{position}', [PositionController::class, 'update'])->middleware('permission:positions.update')->name('positions.update');
    Route::delete('/positions/{position}', [PositionController::class, 'destroy'])->middleware('permission:positions.delete')->name('positions.destroy');

    Route::get('/program-categories', [ProgramCategoryController::class, 'index'])->middleware('permission:program-categories.view')->name('program-categories.index');
    Route::post('/program-categories', [ProgramCategoryController::class, 'store'])->middleware('permission:program-categories.create')->name('program-categories.store');
    Route::put('/program-categories/{programCategory}', [ProgramCategoryController::class, 'update'])->middleware('permission:program-categories.update')->name('program-categories.update');
    Route::delete('/program-categories/{programCategory}', [ProgramCategoryController::class, 'destroy'])->middleware('permission:program-categories.delete')->name('program-categories.destroy');

    // Riwayat penugasan anggota
    Route::get('/members/{member}/assignments', [MemberAssignmentController::class, 'index'])->middleware('permission:assignments.view')->name('members.assignments.index');
    Route::post('/members/{member}/assignments', [MemberAssignmentController::class, 'store'])->middleware('permission:assignments.create')->name('members.assignments.store');
    Route::delete('/members/{member}/assignments/{assignment}', [MemberAssignmentController::class, 'destroy'])->middleware('permission:assignments.delete')->name('members.assignments.destroy');

    // Item media di dalam album
    Route::get('/galleries/{gallery}/items', [GalleryItemController::class, 'index'])->middleware('permission:gallery-items.view')->name('galleries.items.index');
    Route::post('/galleries/{gallery}/items', [GalleryItemController::class, 'store'])->middleware('permission:gallery-items.create')->name('galleries.items.store');
    Route::delete('/galleries/{gallery}/items/{item}', [GalleryItemController::class, 'destroy'])->middleware('permission:gallery-items.delete')->name('galleries.items.destroy');

    // Pesan kontak
    Route::get('/contact-messages', [ContactMessageController::class, 'index'])->middleware('permission:messages.view')->name('contact-messages.index');
    Route::put('/contact-messages/{contactMessage}', [ContactMessageController::class, 'update'])->middleware('permission:messages.handle')->name('contact-messages.update');
    Route::delete('/contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->middleware('permission:messages.archive')->name('contact-messages.destroy');

    Route::get('/users', [UserController::class, 'index'])->middleware('permission:users.view')->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->middleware('permission:users.create')->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('permission:users.update')->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->middleware('permission:users.delete')->name('users.destroy');

    Route::get('/tags', [TagController::class, 'index'])->middleware('permission:tags.view')->name('tags.index');
    Route::post('/tags', [TagController::class, 'store'])->middleware('permission:tags.create')->name('tags.store');
    Route::delete('/tags/{tag}', [TagController::class, 'destroy'])->middleware('permission:tags.delete')->name('tags.destroy');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->middleware('permission:activity-logs.view')->name('activity-logs.index');

    // Profil Organisasi
    Route::get('/organization-profile', [
        \App\Http\Controllers\Admin\OrganizationProfileController::class,
        'edit'
    ])->middleware('permission:profile.view')->name('organization-profile.edit');

    Route::match(['put', 'post'], '/organization-profile', [
        \App\Http\Controllers\Admin\OrganizationProfileController::class,
        'update'
    ])->middleware('permission:profile.update')->name('organization-profile.update');
});

Route::get('/sitemap.xml', function () {

    $programs = Program::query()
        ->where(function ($query) {
            $query->where('publication_status', 'published')
                ->orWhere(function ($legacy) {
                    $legacy->whereNull('publication_status')
                        ->where('status', 'published');
                });
        })
        ->get();

    $galleries = Gallery::query()
        ->where(function ($query) {
            $query->where('publication_status', 'published')
                ->orWhere(function ($legacy) {
                    $legacy->whereNull('publication_status')
                        ->where('status', 'published');
                });
        })
        ->get();

    $posts = Post::query()
        ->where(function ($query) {
            $query->where('publication_status', 'published')
                ->orWhere(function ($legacy) {
                    $legacy->whereNull('publication_status')
                        ->where('status', 'published');
                });
        })
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->get();

    $urls = [
        [
            'loc' => route('frontend.home'),
            'lastmod' => now()->toAtomString(),
        ],
        [
            'loc' => route('frontend.about'),
            'lastmod' => now()->toAtomString(),
        ],
        [
            'loc' => route('frontend.programs'),
            'lastmod' => now()->toAtomString(),
        ],
        [
            'loc' => route('frontend.galleries'),
            'lastmod' => now()->toAtomString(),
        ],
        [
            'loc' => route('frontend.kepengurusan'),
            'lastmod' => now()->toAtomString(),
        ],
        [
            'loc' => route('frontend.posts'),
            'lastmod' => now()->toAtomString(),
        ],
    ];

    foreach ($programs as $program) {
        $urls[] = [
            'loc' => route('frontend.programs.show', $program->slug),
            'lastmod' => $program->updated_at->toAtomString(),
        ];
    }

    foreach ($galleries as $gallery) {
        $urls[] = [
            'loc' => route('frontend.galleries.show', $gallery->slug),
            'lastmod' => $gallery->updated_at->toAtomString(),
        ];
    }

    foreach ($posts as $post) {
        $urls[] = [
            'loc' => route('frontend.posts.show', $post->slug),
            'lastmod' => $post->updated_at->toAtomString(),
        ];
    }

    return response()
        ->view('sitemap', compact('urls'))
        ->header('Content-Type', 'application/xml');
});
