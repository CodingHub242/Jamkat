<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TrainingCourseController;
use App\Http\Controllers\Admin\TrainingModuleController;
use App\Http\Controllers\Admin\TrainingVideoController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;

// Include tuition routes
//require __DIR__ . '/tuition.php';

Route::get('/', function () {
    return view("pages.home");
})->name('home');
Route::view('/services', 'pages.services')->name('services');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('product.show');
Route::view('/training', 'pages.training')->name('training');
Route::view('/about', 'pages.about')->name('about');
Route::view('/blog', 'pages.blog')->name('blog');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/repairs', 'pages.repairs')->name('repairs');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{productId}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

// Checkout routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

// Dashboard (placeholders)
Route::view('/dashboard', 'dashboard.home')->name('dashboard');
Route::view('/dashboard/customers', 'dashboard.customers')->name('dashboard.customers');
Route::view('/dashboard/students', 'dashboard.students')->name('dashboard.students');
Route::view('/dashboard/categories', 'dashboard.categories')->name('dashboard.categories');
Route::view('/dashboard/products', 'dashboard.products')->name('dashboard.products');

Route::get('/check',function(){
try {
        Artisan::call('storage:link');
     //   Artisan::call('config:clear');
     //     Artisan::call('cache:clear');
        return response()->json(['message' => 'Storage link created successfully!'], 200);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to create storage link: ' . $e->getMessage()], 500);
    }
});

// Training routes (Student)
Route::middleware(['auth'])->prefix('learning')->name('training.')->group(function () {
    Route::get('/', [TrainingController::class, 'index'])->name('dashboard');
    Route::get('/course/{course}', [TrainingController::class, 'showCourse'])->name('course');
    Route::get('/course/{course}/video/{video}', [TrainingController::class, 'showVideo'])->name('video');
    Route::post('/video/{video}/progress', [TrainingController::class, 'updateProgress'])->name('progress.update');
    Route::post('/video/{video}/complete', [TrainingController::class, 'markCompleted'])->name('progress.complete');
    Route::get('/enroll/{course}', [TrainingController::class, 'enroll'])->name('enroll');
    Route::post('/enroll/{course}', [TrainingController::class, 'processPayment'])->name('payment.process');
});

// Customer Dashboard routes
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders', [CustomerDashboardController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [CustomerDashboardController::class, 'showOrder'])->name('order.detail');
    Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/services', [CustomerDashboardController::class, 'services'])->name('services');
});

// Customer Auth routes (guest)
Route::middleware('guest')->prefix('customer')->name('customer.')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']);
    Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);
});

// Customer logout (authenticated)
Route::middleware('auth')->prefix('customer')->name('customer.')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
});

// Generic login route (fallback for auth middleware) - Admin login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
        'remember' => 'boolean',
    ]);

    $credentials = $request->only('email', 'password');
    $remember = $request->boolean('remember');

    if (auth()->attempt($credentials, $remember)) {
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Welcome back!');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
})->name('login.post');

// Admin login redirect
Route::get('/admin/login', function () {
    return redirect()->route('login');
});

// Student Auth routes (guest)
Route::middleware('guest')->prefix('student')->name('student.')->group(function () {
    Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [StudentAuthController::class, 'login']);
    Route::get('/register', [StudentAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [StudentAuthController::class, 'register']);
});

// Student logout (authenticated)
Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
});

// Admin routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Categories
    Route::resource('categories', CategoryController::class);
    
    // Products
    Route::resource('products', ProductController::class);
    
    // Services
    Route::resource('services', ServiceController::class);
    
    // Orders
    Route::resource('orders', OrderController::class);
    
    // Customers
    Route::resource('customers', CustomerController::class);
    
    // Training Courses
    Route::resource('training/courses', TrainingCourseController::class)
        ->parameters(['training/courses' => 'course'])
        ->names('training.courses');
    
    // Training Modules (nested under courses)
    Route::prefix('training/courses/{course}/modules')->name('training.courses.modules.')->group(function () {
        Route::get('/', [TrainingModuleController::class, 'index'])->name('index');
        Route::get('/create', [TrainingModuleController::class, 'create'])->name('create');
        Route::post('/', [TrainingModuleController::class, 'store'])->name('store');
        Route::get('/{module}', [TrainingModuleController::class, 'show'])->name('show');
        Route::get('/{module}/edit', [TrainingModuleController::class, 'edit'])->name('edit');
        Route::put('/{module}', [TrainingModuleController::class, 'update'])->name('update');
        Route::delete('/{module}', [TrainingModuleController::class, 'destroy'])->name('destroy');
        Route::post('/reorder', [TrainingModuleController::class, 'reorder'])->name('reorder');
    });
    
    // Training Videos (nested under modules)
    Route::prefix('training/courses/{course}/modules/{module}/videos')->name('training.modules.videos.')->group(function () {
        Route::get('/', [TrainingVideoController::class, 'index'])->name('index');
        Route::get('/create', [TrainingVideoController::class, 'create'])->name('create');
        Route::post('/', [TrainingVideoController::class, 'store'])->name('store');
        Route::get('/{video}', [TrainingVideoController::class, 'show'])->name('show');
        Route::get('/{video}/edit', [TrainingVideoController::class, 'edit'])->name('edit');
        Route::put('/{video}', [TrainingVideoController::class, 'update'])->name('update');
        Route::delete('/{video}', [TrainingVideoController::class, 'destroy'])->name('destroy');
        Route::post('/reorder', [TrainingVideoController::class, 'reorder'])->name('reorder');
    });
});

// Route::get('/admin/sub_changes', [EventController::class, 'assistant']);

// Route::get('alert/staff', function (Request $request) {////transfer success page
//     //send sms
//     $admins = DB::table('users')->where('role_position', 'Staff')->inRandomOrder()->limit(3)->get();
//    // dd($request->all());
 
   
//     $prod = DB::table('products')->where('id', $request->prodID)->get();

//     foreach($prod as $p){
//         //dd($p->prod_name);
//     }

//     foreach($admins as $admin){
//          ///Send SMS to admins that products are expiring
//          
//         $curl = curl_init();

//         curl_setopt_array($curl, [
//             CURLOPT_URL => 'https://sms.arkesel.com/api/v2/sms/send',
//             CURLOPT_HTTPHEADER => ['api-key: ZFRDQVFUVlZyQ0t1c3NsRllNc1U'],
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_ENCODING => '',
//             CURLOPT_MAXREDIRS => 10,
//             CURLOPT_TIMEOUT => 0,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//             CURLOPT_CUSTOMREQUEST => 'POST',
//             CURLOPT_POSTFIELDS => http_build_query([
//                 'sender' => 'ExpiryNote',
//                 'message' => "Receiving this alert because ".$p->prod_name." with serial number ".$p->serial." has expired. Login to the admin panel to view full details",
//                 'recipients' => [$admin->phone],
//                 // When sending SMS to Nigerian recipients, specify the use_case field
//                 // 'use_case' => 'transactional'
//             ]),
//         ]);

//         $response = curl_exec($curl);
//         curl_close($curl);
//         //echo $response;
//         // dd($response);
//     }
//      echo "<script type='text/javascript'>alert('Staff Alert Sent');
//         window.location.href='/admin/expireds';
//      </script>";


// })->name('alert.staff');