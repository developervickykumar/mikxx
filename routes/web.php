<?php
 
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;

  
Route::get('/', function () {
    return view('welcome');
})->name('admin');

// routes/web.php
Route::put('update-profile/{id}', [HomeController::class, 'updateProfile'])->name('update.profile');

Route::middleware('auth')->group(function () {

    Route::prefix('admin')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard');
        })->middleware(['auth', 'verified'])->name('admin.dashboard');


        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
        Route::get('/profile-settings', [ProfileController::class, 'index'])->name('profile.settings');

    });
});

Route::prefix('admin')->group(function () {
    Route::get('/post', [PostController::class, 'index'])->name('post.index');
 
    //categories

    Route::get('/categories/search', [CategoryController::class, 'search'])->name('categories.search');

    Route::resource('categories', CategoryController::class);

    Route::get('/categories/assign-icons', [CategoryController::class, 'autoAssignIconsFromJson']);

    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit']);
    Route::post('/categories/{id}/update', [CategoryController::class, 'update']);
    Route::get('/categories/show/{name}', [CategoryController::class, 'show'])->name('categories.show');

    Route::post('/categories/{id}/copy', [CategoryController::class, 'copyCategory']);
    Route::post('/categories/{id}/move', [CategoryController::class, 'moveCategory']);

    Route::post('/categories/{id}/verify-pin', [CategoryController::class, 'verifyPin'])->name('categories.verifyPin');
    // Route::post('/categories/{id}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggleStatus');
    Route::post('/categories/{id}/update-status', [CategoryController::class, 'updateStatus']);

    Route::post('/categories/{id}/toggle-protection', [CategoryController::class, 'toggleProtection']);

    Route::post('/category/{id}/update-icon', [CategoryController::class, 'updateIcon']);
    Route::post('/categories/{id}/update-image', [CategoryController::class, 'updateImage'])->name('category.updateImage');

    Route::post('categories/reorder', [CategoryController::class, 'reorder']);

    Route::post('categories/bulk-action', [CategoryController::class, 'bulkAction']);

    Route::post('/hierarchy/store', [CategoryController::class, 'storeHierarchy']);

    Route::get('/hierarchy/{id}/children', [CategoryController::class, 'getHierarchyChildren']);

    Route::post('/category-media-upload', [CategoryController::class, 'mediaUpload'])->name('category.media.upload');
    // Route::put('/update-category-media/{id}', [CategoryController::class, 'categoryUpdate']);
    Route::delete('/delete-category-media/{id}', [CategoryController::class, 'categoryMediaDestroy']);

    Route::get('/categories/icon-by-label/{label}', [CategoryController::class, 'getIconByLabel']);

    Route::get('/categories/{id}/children', [CategoryController::class, 'getChildren']);

    Route::get('/categories/children-by-name/{name}', [CategoryController::class, 'getChildrenByName']);

    Route::post('/category/store-app-label', [App\Http\Controllers\CategoryController::class, 'storeAppLabel'])->name('category.storeAppLabel');

    Route::get('/categories/filter-by-label/{label}', [CategoryController::class, 'filterByLabel']);

    Route::get('/categories/{id}/all-subcategories', [CategoryController::class, 'getAllSubcategories']);

    Route::get('/form-builder/get-child-by-name/{name}', [FormBuilderController::class, 'getChildByName']);

    Route::get('/categories/{id}/counts', [CategoryController::class, 'getCounts']);

    Route::get('/categories/{id}/direct-subcategories', [CategoryController::class, 'getDirectSubcategories']);

    Route::get('/quick-access/view/{id}', [CategoryController::class, 'showQuickAccess'])->name('quick.access.view');

    Route::get('/categories/{id}/childrens', [CategoryController::class, 'getChildrens']);

    Route::get('admin/categories/{id}/children-html', [CategoryController::class, 'getChildrenHtml']);

    Route::get('/ajax/category/{id}/template', [CategoryController::class, 'loadTemplate']);

    Route::put('/admin/categories/{id}/update-code', [CategoryController::class, 'updateCode'])->name('categories.updateCode');

    Route::post('/category/toggle-publish', [CategoryController::class, 'togglePublish'])->name('category.toggle-publish');
 

    Route::post('/update-profile/bio-achievements', [ProfileController::class, 'updateBioAndAchievements'])->name('update.profile.bio.achievements');

   
});

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/assign-role', [UserController::class, 'assignRoleForm'])->name('users.assignRoleForm');
    Route::post('/users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assignRole');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/updateProfileFields', [ProfileController::class, 'updateProfileFields'])->name('updateProfileFields');



// Post Shortcuts
Route::get('/post/shortcut', [App\Http\Controllers\PostShortcutController::class, 'index'])->name('post.shortcut');

// Individual Create Pages
Route::get('/post/create/{type}', [App\Http\Controllers\PostShortcutController::class, 'create'])->name('post.create');

require __DIR__.'/auth.php';

Route::get('/edit-profile/{id}', [App\Http\Controllers\HomeController::class, 'editProfile'])->name('editProfile');
Route::post('/media/upload', [CandidateController::class, 'storeMedia'])->name('media.upload');

Route::post('/update-password/{id}', [App\Http\Controllers\HomeController::class, 'updatePassword'])->name('updatePassword');

Route::patch('/admin/password', [HomeController::class, 'updateAdminPassword'])->name('admin.updatePassword');
 
  
Route::view('/chat', 'backend.chat')->name('chat.index');

Route::get('/check-env', function () {
    return [
        'env_file' => base_path('.env'),
        'api_key' => env('OPENAI_API_KEY'),
    ];
}); 