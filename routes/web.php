<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\FactoryTourController;
use App\Http\Controllers\Admin\AlbumController;
use App\Http\Controllers\Admin\BanController;
use App\Http\Controllers\Admin\BasicSettingsController;
use App\Http\Controllers\Admin\ContentBlockController;
use App\Http\Controllers\Admin\CrudController;
use App\Http\Controllers\Admin\CustomFieldController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DppController;
use App\Http\Controllers\Admin\DppCrudController;
use App\Http\Controllers\Admin\HeroSliderController;
use App\Http\Controllers\Admin\LiveDataPlanController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OptimizationController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ResumeController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Website\AboutUsController;
use Illuminate\Support\Facades\Route;

// Language Switch (frontend only)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Frontpage Homepage
Route::get('/', [HomeController::class, 'index'])->name('site.home');

// Admin Panel routes group
Route::prefix('admin')->group(function () {

    // Guest Auth routes with rate limiting + honeypot
    Route::middleware(['guest', 'throttle:5,10', 'honeypot'])->group(function () {
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('admin.login');
        Route::post('login', [LoginController::class, 'login'])->name('admin.login.submit');
        Route::get('login/2fa', [LoginController::class, 'showTwoFactorForm'])->name('admin.login.2fa');
        Route::post('login/2fa', [LoginController::class, 'verifyTwoFactor'])->name('admin.login.2fa.verify');
    });

    // Authenticated admin routes
    Route::middleware('admin.auth')->group(function () {

        // Logout
        Route::post('logout', [LoginController::class, 'logout'])->name('admin.logout');

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

        // Global Admin Search
        Route::get('search', [DashboardController::class, 'search'])->name('admin.search');

        // Website User Manual
        Route::get('user-manual', [DashboardController::class, 'userManual'])->name('admin.user-manual');

        // 1. RBAC (Roles & Permissions)
        Route::prefix('roles')->name('admin.roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('permission:view-roles');
            Route::get('/create', [RoleController::class, 'create'])->name('create')->middleware('permission:create-roles');
            Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('permission:create-roles');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('permission:edit-roles');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update')->middleware('permission:edit-roles');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('permission:delete-roles');
        });

        // 1b. User Management
        Route::prefix('users')->name('admin.users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index')->middleware('permission:view-users');
            Route::get('/create', [UserController::class, 'create'])->name('create')->middleware('permission:create-users');
            Route::post('/', [UserController::class, 'store'])->name('store')->middleware('permission:create-users');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit')->middleware('permission:edit-users');
            Route::put('/{user}', [UserController::class, 'update'])->name('update')->middleware('permission:edit-users');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy')->middleware('permission:delete-users');
            Route::get('/{user}/activities', [UserController::class, 'activities'])->name('activities')->middleware('permission:edit-users');
            Route::get('/{user}/reset-password', [UserController::class, 'resetPasswordForm'])->name('reset-password')->middleware('permission:edit-users');
            Route::put('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('reset-password.submit')->middleware('permission:edit-users');
            Route::get('/{user}/reset-password/verify', [UserController::class, 'verifyResetPasswordForm'])->name('reset-password.verify')->middleware('permission:edit-users');
            Route::post('/{user}/reset-password/verify', [UserController::class, 'verifyResetPassword'])->name('reset-password.verify.submit')->middleware('permission:edit-users');
        });

        // 1c. Image Albums
        Route::prefix('albums')->name('admin.albums.')->group(function () {
            Route::get('/', [AlbumController::class, 'index'])->name('index')->middleware('permission:view-image_galleries');
            Route::get('/create', [AlbumController::class, 'create'])->name('create')->middleware('permission:create-image_galleries');
            Route::post('/', [AlbumController::class, 'store'])->name('store')->middleware('permission:create-image_galleries');
            Route::get('/{album}/edit', [AlbumController::class, 'edit'])->name('edit')->middleware('permission:edit-image_galleries');
            Route::put('/{album}', [AlbumController::class, 'update'])->name('update')->middleware('permission:edit-image_galleries');
            Route::delete('/{album}', [AlbumController::class, 'destroy'])->name('destroy')->middleware('permission:delete-image_galleries');
            Route::get('/{album}/images', [AlbumController::class, 'images'])->name('images')->middleware('permission:edit-image_galleries');
            Route::post('/{album}/upload-images', [AlbumController::class, 'uploadImages'])->name('upload-images')->middleware('permission:create-image_galleries');
            Route::put('/image/{image}/update', [AlbumController::class, 'updateImage'])->name('update-image')->middleware('permission:edit-image_galleries');
            Route::delete('/image/{image}/delete', [AlbumController::class, 'deleteImage'])->name('delete-image')->middleware('permission:delete-image_galleries');
        });

        // 2. Form Builder (Custom Fields definitions)
        Route::prefix('custom-fields')->name('admin.custom_fields.')->group(function () {
            Route::get('/', [CustomFieldController::class, 'index'])->name('index')->middleware('permission:view-custom_fields');
            Route::post('/', [CustomFieldController::class, 'store'])->name('store')->middleware('permission:create-custom_fields');
            Route::get('/{customField}/edit', [CustomFieldController::class, 'edit'])->name('edit')->middleware('permission:edit-custom_fields');
            Route::put('/{customField}', [CustomFieldController::class, 'update'])->name('update')->middleware('permission:edit-custom_fields');
            Route::delete('/{customField}', [CustomFieldController::class, 'destroy'])->name('destroy')->middleware('permission:delete-custom_fields');
        });

        // 3. Ban Manager
        Route::prefix('bans')->name('admin.bans.')->group(function () {
            Route::get('/', [BanController::class, 'index'])->name('index')->middleware('permission:view-bans');
            Route::post('/', [BanController::class, 'store'])->name('store')->middleware('permission:create-bans');
            Route::put('/{id}/revoke', [BanController::class, 'revoke'])->name('revoke')->middleware('permission:revoke-bans');
        });

        // 4. Page Builder (Dynamic Pages)
        Route::prefix('pages')->name('admin.pages.')->group(function () {
            Route::get('/', [PageController::class, 'index'])->name('index')->middleware('permission:view-pages');
            Route::get('/create', [PageController::class, 'create'])->name('create')->middleware('permission:create-pages');
            Route::post('/', [PageController::class, 'store'])->name('store')->middleware('permission:create-pages');
            Route::get('/{page}/edit', [PageController::class, 'edit'])->name('edit')->middleware('permission:edit-pages');
            Route::put('/{page}', [PageController::class, 'update'])->name('update')->middleware('permission:edit-pages');
            Route::delete('/{page}', [PageController::class, 'destroy'])->name('destroy')->middleware('permission:delete-pages');
            Route::post('/upload-file', [PageController::class, 'uploadFile'])->name('upload_file')->middleware('permission:create-pages');
        });

        // 5. Menu Builder
        Route::prefix('menus')->name('admin.menus.')->group(function () {
            Route::get('/', [MenuController::class, 'index'])->name('index')->middleware('permission:view-menus');
            Route::get('/create', [MenuController::class, 'create'])->name('create')->middleware('permission:create-menus');
            Route::post('/', [MenuController::class, 'store'])->name('store')->middleware('permission:create-menus');
            Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit')->middleware('permission:edit-menus');
            Route::put('/{menu}', [MenuController::class, 'update'])->name('update')->middleware('permission:edit-menus');
            Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy')->middleware('permission:delete-menus');
        });

        // 6. Blog Posts
        Route::prefix('posts')->name('admin.posts.')->group(function () {
            Route::get('/', [PostController::class, 'index'])->name('index')->middleware('permission:view-posts');
            Route::get('/create', [PostController::class, 'create'])->name('create')->middleware('permission:create-posts');
            Route::post('/', [PostController::class, 'store'])->name('store')->middleware('permission:create-posts');
            Route::get('/{post}/edit', [PostController::class, 'edit'])->name('edit')->middleware('permission:edit-posts');
            Route::put('/{post}', [PostController::class, 'update'])->name('update')->middleware('permission:edit-posts');
            Route::delete('/{post}', [PostController::class, 'destroy'])->name('destroy')->middleware('permission:delete-posts');
        });
        // about section
        Route::prefix('about')->name('admin.about.')->group(function () {
            Route::get('/', [AboutController::class, 'index'])->name('index')->middleware('permission:index-about');
            Route::get('/create', [AboutController::class, 'create'])->name('create')->middleware('permission:create-about');
            Route::post('/', [AboutController::class, 'store'])->name('store')->middleware('permission:create-about');
            Route::get('/{about}/edit', [AboutController::class, 'edit'])->name('edit')->middleware('permission:edit-about');
            Route::put('/{about}', [AboutController::class, 'update'])->name('update')->middleware('permission:edit-about');
            Route::post('/{about}/toggle', [AboutController::class, 'toggleStatus'])->name('toggle')->middleware('permission:edit-about');
            Route::delete('/{about}', [AboutController::class, 'destroy'])->name('destroy')->middleware('permission:delete-about');
        });
        // factory tour section
        Route::prefix('factory-tour')->name('admin.factory-tour.')->group(function () {
            Route::get('/', [FactoryTourController::class, 'index'])->name('index')->middleware('permission:index-factory-tour');
            Route::get('/create', [FactoryTourController::class, 'create'])->name('create')->middleware('permission:create-factory-tour');
            Route::post('/', [FactoryTourController::class, 'store'])->name('store')->middleware('permission:create-factory-tour');
            Route::get('/{factoryTour}/edit', [FactoryTourController::class, 'edit'])->name('edit')->middleware('permission:edit-factory-tour');
            Route::put('/{factoryTour}', [FactoryTourController::class, 'update'])->name('update')->middleware('permission:edit-factory-tour');
            Route::post('/{factoryTour}/toggle', [FactoryTourController::class, 'toggleStatus'])->name('toggle')->middleware('permission:edit-factory-tour');
            Route::delete('/{factoryTour}', [FactoryTourController::class, 'destroy'])->name('destroy')->middleware('permission:delete-factory-tour');
        });
        // 7. HR Careers Resumes Manager
        Route::prefix('resumes')->name('admin.resumes.')->group(function () {
            Route::get('/', [ResumeController::class, 'index'])->name('index')->middleware('permission:view-resumes');
            Route::get('/{id}/download', [ResumeController::class, 'download'])->name('download')->middleware('permission:download-resumes');
            Route::put('/{id}/status', [ResumeController::class, 'updateStatus'])->name('status')->middleware('permission:manage-resumes');
            Route::delete('/{id}', [ResumeController::class, 'destroy'])->name('destroy')->middleware('permission:manage-resumes');
        });
        // 8. Social Content Planner
        Route::prefix('live-data')->name('admin.live_data.')->group(function () {
            Route::get('/', [LiveDataPlanController::class, 'index'])->name('index')->middleware('permission:view-live_data_plans');
            Route::get('/create', [LiveDataPlanController::class, 'create'])->name('create')->middleware('permission:create-live_data_plans');
            Route::post('/', [LiveDataPlanController::class, 'store'])->name('store')->middleware('permission:create-live_data_plans');
            Route::get('/{id}/edit', [LiveDataPlanController::class, 'edit'])->name('edit')->middleware('permission:edit-live_data_plans');
            Route::put('/{id}', [LiveDataPlanController::class, 'update'])->name('update')->middleware('permission:edit-live_data_plans');
            Route::delete('/{id}', [LiveDataPlanController::class, 'destroy'])->name('destroy')->middleware('permission:delete-live_data_plans');
            Route::post('/{id}/execute', [LiveDataPlanController::class, 'executePost'])->name('execute')->middleware('permission:execute-live_data_plans');
        });

        // 10. Section Manager (Homepage Sections)
        Route::prefix('sections')->name('admin.sections.')->group(function () {
            Route::get('/', [SectionController::class, 'index'])->name('index');
            Route::post('/', [SectionController::class, 'store'])->name('store');
            Route::put('/{section}', [SectionController::class, 'update'])->name('update');
            Route::delete('/{section}', [SectionController::class, 'destroy'])->name('destroy');
            Route::post('/{section}/toggle', [SectionController::class, 'toggle'])->name('toggle');
            Route::post('/reorder', [SectionController::class, 'reorder'])->name('reorder');
        });

        // 11. Theme Customizer
        Route::prefix('theme')->name('admin.theme.')->group(function () {
            Route::get('/', [ThemeController::class, 'index'])->name('index');
            Route::post('/update-colors', [ThemeController::class, 'updateColors'])->name('update-colors');
            Route::post('/reset', [ThemeController::class, 'resetTheme'])->name('reset');
        });

        // 11b. Image Optimization
        Route::prefix('optimization')->name('admin.optimization.')->group(function () {
            Route::get('/', [OptimizationController::class, 'index'])->name('index');
            Route::post('/update', [OptimizationController::class, 'update'])->name('update');
            Route::post('/scan', [OptimizationController::class, 'scanAll'])->name('scan');
            Route::get('/reset', [OptimizationController::class, 'reset'])->name('reset');
        });

        // 11c. Website Basic Settings
        Route::prefix('basic-settings')->name('admin.basic-settings.')->group(function () {
            Route::get('/', [BasicSettingsController::class, 'index'])->name('index');
            Route::put('/', [BasicSettingsController::class, 'update'])->name('update');
            Route::get('/reset-logo/{type}', [BasicSettingsController::class, 'resetLogo'])->name('reset-logo');
        });

        // 11c. Developer Dashboard
        Route::prefix('developer')->name('admin.developer.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\DeveloperController::class, 'index'])->name('index');
            Route::post('/migrate', [\App\Http\Controllers\Admin\DeveloperController::class, 'runMigrations'])->name('migrate');
            Route::post('/seed', [\App\Http\Controllers\Admin\DeveloperController::class, 'runSeeders'])->name('seed');
            Route::post('/migrate-fresh', [\App\Http\Controllers\Admin\DeveloperController::class, 'migrateFresh'])->name('migrate-fresh');
            Route::post('/backup', [\App\Http\Controllers\Admin\DeveloperController::class, 'backupDatabase'])->name('backup');
            Route::get('/backup/{filename}', [\App\Http\Controllers\Admin\DeveloperController::class, 'downloadBackup'])->name('backup-download');
            Route::post('/security', [\App\Http\Controllers\Admin\DeveloperController::class, 'updateSecurity'])->name('security');
            Route::post('/mail-sms', [\App\Http\Controllers\Admin\DeveloperController::class, 'updateMailSms'])->name('mail-sms');
            Route::post('/version', [\App\Http\Controllers\Admin\DeveloperController::class, 'updateVersion'])->name('version');
            Route::post('/maintenance', [\App\Http\Controllers\Admin\DeveloperController::class, 'toggleMaintenance'])->name('maintenance');
            Route::post('/deploy-export', [\App\Http\Controllers\Admin\DeveloperController::class, 'exportDeployment'])->name('deploy-export');

            // Database Table Data (Inline CRUD)
            Route::get('/table/{tableName}', [\App\Http\Controllers\Admin\DeveloperController::class, 'showTable'])->name('show-table');
            Route::post('/table/{tableName}/update/{id}', [\App\Http\Controllers\Admin\DeveloperController::class, 'updateRow'])->name('update-row');
            Route::post('/table/{tableName}/insert', [\App\Http\Controllers\Admin\DeveloperController::class, 'insertRow'])->name('insert-row');
            Route::post('/table/{tableName}/delete/{id}', [\App\Http\Controllers\Admin\DeveloperController::class, 'deleteRow'])->name('delete-row');

            // Seeder Management
            Route::post('/run-seeder', [\App\Http\Controllers\Admin\DeveloperController::class, 'runSpecificSeeder'])->name('run-seeder');

            // MySQL Status & Optimization
            Route::get('/mysql-status', [\App\Http\Controllers\Admin\DeveloperController::class, 'mysqlStatusPage'])->name('mysql-status');
            Route::post('/optimize-table', [\App\Http\Controllers\Admin\DeveloperController::class, 'optimizeTable'])->name('optimize-table');
            Route::post('/optimize-all', [\App\Http\Controllers\Admin\DeveloperController::class, 'optimizeAllTables'])->name('optimize-all');
            Route::post('/kill-query', [\App\Http\Controllers\Admin\DeveloperController::class, 'killQuery'])->name('kill-query');
        });

        // 12. Homepage Templates
        Route::prefix('templates')->name('admin.templates.')->group(function () {
            Route::get('/', [TemplateController::class, 'index'])->name('index');
            Route::post('/', [TemplateController::class, 'store'])->name('store');
            Route::post('/custom', [TemplateController::class, 'storeCustom'])->name('storeCustom');
            Route::post('/{template}/activate', [TemplateController::class, 'activate'])->name('activate');
            Route::post('/{template}/deactivate', [TemplateController::class, 'deactivate'])->name('deactivate');
            Route::delete('/{template}', [TemplateController::class, 'destroy'])->name('destroy');
        });

        // 13. Content Blocks Manager
        Route::prefix('content-blocks')->name('admin.content-blocks.')->group(function () {
            Route::get('/', [ContentBlockController::class, 'index'])->name('index');
            Route::get('/create', [ContentBlockController::class, 'create'])->name('create');
            Route::post('/', [ContentBlockController::class, 'store'])->name('store');
            Route::get('/{content_block}/edit', [ContentBlockController::class, 'edit'])->name('edit');
            Route::put('/{content_block}', [ContentBlockController::class, 'update'])->name('update');
            Route::delete('/{content_block}', [ContentBlockController::class, 'destroy'])->name('destroy');
        });

        // 14. Translation Manager
        Route::prefix('translations')->name('admin.translations.')->group(function () {
            Route::get('/', [TranslationController::class, 'index'])->name('index');
            Route::post('/update', [TranslationController::class, 'update'])->name('update');
            Route::post('/bulk-update', [TranslationController::class, 'bulkUpdate'])->name('bulkUpdate');
            Route::get('/missing', [TranslationController::class, 'missing'])->name('missing');
            Route::post('/scan', [TranslationController::class, 'scan'])->name('scan');
            Route::post('/fill-missing', [TranslationController::class, 'fillMissing'])->name('fillMissing');
        });

        // 8b. Hero Slider Management (Unified slides + stats)
        Route::prefix('hero-slider')->name('admin.hero-slider.')->group(function () {
            Route::get('/', [HeroSliderController::class, 'index'])->name('index');
            Route::post('/slides', [HeroSliderController::class, 'storeSlide'])->name('slide.store');
            Route::put('/slides/{slide}', [HeroSliderController::class, 'updateSlide'])->name('slide.update');
            Route::delete('/slides/{slide}', [HeroSliderController::class, 'destroySlide'])->name('slide.destroy');
            Route::post('/slides/{slide}/toggle', [HeroSliderController::class, 'toggleSlide'])->name('slide.toggle');
            Route::post('/slides/reorder', [HeroSliderController::class, 'reorderSlides'])->name('slides.reorder');
            Route::post('/stats', [HeroSliderController::class, 'storeStat'])->name('stat.store');
            Route::put('/stats/{stat}', [HeroSliderController::class, 'updateStat'])->name('stat.update');
            Route::delete('/stats/{stat}', [HeroSliderController::class, 'destroyStat'])->name('stat.destroy');
            Route::post('/stats/reorder', [HeroSliderController::class, 'reorderStats'])->name('stats.reorder');
        });

        // 9. Generic CRUD Route (Sliders, Notices, Banners, Footer, Contact Config, Subscribers, Submissions, Circulars, Galleries)
        // AuthorizePermission middleware dynamically parses module name and method
        Route::prefix('crud/{module}')->name('admin.crud.')->middleware('permission:dynamic')->group(function () {
            Route::get('/', [CrudController::class, 'index'])->name('index');
            Route::post('/send-email', [CrudController::class, 'sendEmail'])->name('send_email');
            Route::get('/create', [CrudController::class, 'create'])->name('create');
            Route::post('/', [CrudController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [CrudController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CrudController::class, 'update'])->name('update');
            Route::delete('/{id}', [CrudController::class, 'destroy'])->name('destroy');
        });

        // 15. Digital Product Passports (DPP) — Standalone system
        Route::prefix('dpp')->name('admin.dpp.')->group(function () {
            Route::get('/', [DppController::class, 'index'])->name('index');
            Route::get('/import', [DppController::class, 'importForm'])->name('import');
            Route::post('/import', [DppController::class, 'import'])->name('import.process');
            Route::get('/template/download', [DppController::class, 'downloadTemplate'])->name('template.download');
            Route::get('/create', [DppController::class, 'create'])->name('create');
            Route::post('/', [DppController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [DppController::class, 'edit'])->name('edit');
            Route::put('/{id}', [DppController::class, 'update'])->name('update');
            Route::delete('/{id}', [DppController::class, 'destroy'])->name('destroy');
            Route::get('/subcategories/{categoryId}', [DppController::class, 'getSubcategories'])->name('subcategories');
        });

        // 15b. DPP Supporting Entities CRUD (Buyers, Categories, Subcategories, Suppliers)
        Route::prefix('dpp-crud')->name('admin.dpp-crud.')->group(function () {
            Route::get('/{entity}', [DppCrudController::class, 'index'])->name('index');
            Route::get('/{entity}/create', [DppCrudController::class, 'create'])->name('create');
            Route::post('/{entity}', [DppCrudController::class, 'store'])->name('store');
            Route::get('/{entity}/{id}/edit', [DppCrudController::class, 'edit'])->name('edit');
            Route::put('/{entity}/{id}', [DppCrudController::class, 'update'])->name('update');
            Route::delete('/{entity}/{id}', [DppCrudController::class, 'destroy'])->name('destroy');
        });

        // 16. SOC (Security Observation & Control)
        Route::prefix('soc')->name('admin.soc.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SocController::class, 'index'])->name('index');

            // Visitor Log
            Route::get('/visitor-log', [\App\Http\Controllers\Admin\SocController::class, 'visitorLog'])->name('visitor-log');
            Route::post('/visitor-log/clear', [\App\Http\Controllers\Admin\SocController::class, 'visitorLogClear'])->name('visitor-log.clear');

            // Visitor Uploads
            Route::get('/visitor-uploads', [\App\Http\Controllers\Admin\SocController::class, 'visitorUploads'])->name('visitor-uploads');

            // Download Log
            Route::get('/download-log', [\App\Http\Controllers\Admin\SocController::class, 'downloadLog'])->name('download-log');

            // Security Log
            Route::get('/security-log', [\App\Http\Controllers\Admin\SocController::class, 'securityLog'])->name('security-log');
            Route::post('/security-log/run', [\App\Http\Controllers\Admin\SocController::class, 'securityLogRun'])->name('security-log.run');

            // Security Test
            Route::get('/security-test', [\App\Http\Controllers\Admin\SocController::class, 'securityTest'])->name('security-test');
            Route::post('/security-test/run', [\App\Http\Controllers\Admin\SocController::class, 'securityTestRun'])->name('security-test.run');

            // Performance
            Route::get('/performance', [\App\Http\Controllers\Admin\SocController::class, 'performance'])->name('performance');
            Route::post('/performance/run', [\App\Http\Controllers\Admin\SocController::class, 'performanceRun'])->name('performance.run');

            // Optimization
            Route::get('/optimize', [\App\Http\Controllers\Admin\SocController::class, 'optimize'])->name('optimize');
            Route::post('/optimize/run', [\App\Http\Controllers\Admin\SocController::class, 'optimizeRun'])->name('optimize.run');
            Route::post('/optimize/all', [\App\Http\Controllers\Admin\SocController::class, 'optimizeAll'])->name('optimize.all');

            // DNS & Speed
            Route::get('/dns-speed', [\App\Http\Controllers\Admin\SocController::class, 'dnsSpeed'])->name('dns-speed');
            Route::post('/dns-speed/run', [\App\Http\Controllers\Admin\SocController::class, 'dnsSpeedRun'])->name('dns-speed.run');

            // Crawler
            Route::get('/crawler', [\App\Http\Controllers\Admin\SocController::class, 'crawler'])->name('crawler');
            Route::post('/crawler/run', [\App\Http\Controllers\Admin\SocController::class, 'crawlerRun'])->name('crawler.run');
            Route::get('/crawler/{crawl_job}', [\App\Http\Controllers\Admin\SocController::class, 'crawlerView'])->name('crawler.view');
            Route::get('/crawler/{crawl_job}/download-all', [\App\Http\Controllers\Admin\SocController::class, 'crawlerDownloadAll'])->name('crawler.download-all');
            Route::post('/crawler/{crawl_job}/download-selected', [\App\Http\Controllers\Admin\SocController::class, 'crawlerDownloadSelected'])->name('crawler.download-selected');
            Route::post('/crawler/{crawl_job}/export', [\App\Http\Controllers\Admin\SocController::class, 'crawlerExport'])->name('crawler.export');
            Route::delete('/crawler/{crawl_job}/delete-selected', [\App\Http\Controllers\Admin\SocController::class, 'crawlerDeleteSelected'])->name('crawler.delete-selected');
            Route::delete('/crawler/{crawl_job}', [\App\Http\Controllers\Admin\SocController::class, 'crawlerDelete'])->name('crawler.delete');

            // IP & Country Blocking
            Route::get('/blocking', [\App\Http\Controllers\Admin\SocController::class, 'blocking'])->name('blocking');
            Route::post('/blocking/store', [\App\Http\Controllers\Admin\SocController::class, 'blockingStore'])->name('blocking.store');
            Route::post('/blocking/{blocked_ip}/toggle', [\App\Http\Controllers\Admin\SocController::class, 'blockingToggle'])->name('blocking.toggle');
            Route::delete('/blocking/{blocked_ip}', [\App\Http\Controllers\Admin\SocController::class, 'blockingDelete'])->name('blocking.delete');

            // VPN Toggle
            Route::post('/vpn-toggle', [\App\Http\Controllers\Admin\SocController::class, 'vpnToggle'])->name('vpn-toggle');
            Route::get('/vpn-status', [\App\Http\Controllers\Admin\SocController::class, 'vpnStatus'])->name('vpn-status');
        });
    });
});

// --- Public Site Frontend Routes ---
Route::post('/subscribe', [HomeController::class, 'subscribe'])->name('site.subscribe');
Route::get('/sustainability', [HomeController::class, 'sustainability'])->name('site.sustainability');
Route::get('/catalog', [HomeController::class, 'catalog'])->name('site.catalog');
Route::get('/catalog/{slug}', [HomeController::class, 'catalogCategory'])->name('site.catalog.show');
Route::get('/contact', [HomeController::class, 'contact'])->name('site.contact');
Route::post('/contact/submit', [HomeController::class, 'submitContact'])->name('site.contact.submit');
Route::post('/rfq/submit', [HomeController::class, 'submitRfq'])->name('site.rfq.submit');
Route::get('/careers', [HomeController::class, 'careers'])->name('site.careers');
Route::get('/careers/{id}', [HomeController::class, 'careerDetail'])->name('site.careers.show');
Route::post('/careers/{id}/apply', [HomeController::class, 'submitResume'])->name('site.careers.apply');


// Inner Pages
Route::get('/industry', [HomeController::class, 'industry'])->name('site.industry');
Route::get('/supplier-directory', [HomeController::class, 'supplierDirectory'])->name('site.supplier-directory');
Route::get('/supply-chain', [HomeController::class, 'supplyChain'])->name('site.supply-chain');
Route::get('/certifications', [HomeController::class, 'certifications'])->name('site.certifications');
Route::get('/certifications/{id}/{slug?}', [HomeController::class, 'certificationDetail'])->name('site.certifications.detail');
Route::get('/partners/{slug}', [HomeController::class, 'clientDetail'])->name('site.client.detail');
Route::get('/resources', [HomeController::class, 'resources'])->name('site.resources');
// about us
Route::get('/company-overview', [AboutUsController::class, 'aboutUs'])->name('site.about-us');
Route::get('/factory-tour', [AboutUsController::class, 'factoryTour'])->name('site.factory-tour');
// Public Digital Product Passport (DPP) page — for QR code scanning
Route::get('/dpp/{uid}', [HomeController::class, 'showDpp'])->name('site.dpp.show');
Route::get('/dpp/{uid}/tag', [HomeController::class, 'showDppQrTag'])->name('site.dpp.tag');

// Dynamic Page slug catch-all (Must be last!)
Route::get('/{slug}', [HomeController::class, 'showPage'])->name('site.page');
