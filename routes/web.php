<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\SocialController;

use Illuminate\Http\Request;

// Email/password login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/login/google', [SocialController::class, 'googleLogin'])->name('auth.google');
Route::get('/auth/google-callback', [SocialController::class, 'googleAuthentication']);

Route::get('/admin/dashboard', [AdminController::class, 'AdDashboard'])->name('admin.dashboard');
Route::get('/admin/apartment', [AdminController::class, 'AdApartment'])->name('admin.apartment');
Route::get('/admin/bookings', [AdminController::class, 'AdBooking'])->name('admin.booking');
Route::get('/admin/bookings/details/{id}', [AdminController::class, 'getBookingDetails'])->name('admin.bookings.details');
Route::post('/admin/bookings/update/{id}', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.update');
Route::get('/admin/rentals', [AdminController::class, 'AdRental'])->name('admin.rental');
Route::get('/admin/review', [AdminController::class, 'AdReviewClient'])->name('admin.reviewclient');
Route::get('/admin/users', [AdminController::class, 'AdUsers'])->name('admin.users');
Route::get('/admin/createaccount', [AdminController::class, 'AdLandlordAccount'])->name('admin.createlandlordaccount');
Route::post('/admin/createaccount', [AdminController::class, 'AdLandlordAcc'])->name('admin.landlord.store');
Route::post('/properties/approve/{id}', [AdminController::class, 'approve'])->name('properties.approve');

// Admin Chat Routes
Route::get('/admin/chat', [AdminController::class, 'AdChat'])->name('admin.chat');
Route::post('/admin/chat/send', [AdminController::class, 'sendMessage'])->name('admin.chat.send');

// Admin Notification Routes
Route::get('/admin/notifications', [AdminController::class, 'getNotifications'])->name('admin.notifications');
Route::post('/admin/notifications/{id}/read', [AdminController::class, 'markNotificationAsRead'])->name('admin.notifications.read');
Route::post('/admin/notifications/read-all', [AdminController::class, 'markAllNotificationsAsRead'])->name('admin.notifications.read-all');

// Admin Reports Route
Route::get('/admin/reports', [AdminController::class, 'AdminReports'])->name('admin.reports');

Route::get('/owner/dashboard', [OwnerController::class, 'OwnerDashboard'])->name('owner.dashboard');
Route::get('/owner/properties', [OwnerController::class, 'OwnerProperty'])->name('owner.property');
Route::get('/owner/bookings', [OwnerController::class, 'OwnerBooking'])->name('owner.booking');
Route::get('/owner/bookings/details/{id}', [OwnerController::class, 'getBookingDetails'])->name('owner.bookings.details');
Route::post('/owner/bookings/update/{id}', [OwnerController::class, 'updateBookingStatus'])->name('owner.bookings.update');
Route::post('/owner/properties/store', [OwnerController::class, 'store'])->name('properties.store');
Route::post('/owner/properties/update/{id}', [OwnerController::class, 'update'])->name('properties.update');
Route::post('/update-property-image', [OwnerController::class, 'updateImage']);
Route::post('/add-more-images', [OwnerController::class, 'addMoreImages'])->name('properties.addMoreImages');
Route::post('/delete-property-image', [OwnerController::class, 'deleteImage'])->name('properties.deleteImage');
Route::get('/owner/rentals', [OwnerController::class, 'OwnerRental'])->name('owner.rental');

// Add this new route for owner user details
Route::get('/owner/userdetails', [OwnerController::class, 'OwnerUserDetails'])->name('owner.userdetails');
Route::post('/owner/userdetails/update', [OwnerController::class, 'updateOwnerProfile'])->name('owner.userdetails.update');
Route::post('/owner/userdetails/change-password', [OwnerController::class, 'changeOwnerPassword'])->name('owner.change.password');
Route::get('/owner/check-gcash', [OwnerController::class, 'checkGcashDetails'])->name('owner.check.gcash');
Route::get('/owner/gcash-payments', [OwnerController::class, 'gcashPaymentDetails'])->name('owner.gcash.payments');
Route::post('/owner/gcash-payments/verify/{bookingId}', [OwnerController::class, 'verifyGcashPayment'])->name('owner.gcash.verify');
Route::post('/owner/gcash-payments/reject/{bookingId}', [OwnerController::class, 'rejectGcashPayment'])->name('owner.gcash.reject');

// Add routes for admin user details
Route::get('/admin/userdetails', [AdminController::class, 'AdminUserDetails'])->name('admin.userdetails');
Route::post('/admin/userdetails/update', [AdminController::class, 'updateAdminProfile'])->name('admin.userdetails.update');
Route::post('/admin/userdetails/change-password', [AdminController::class, 'changeAdminPassword'])->name('admin.change.password');

// Owner Chat Routes
Route::get('/owner/chat/{admin_name?}', [OwnerController::class, 'OwnerChat'])->name('owner.chat');
Route::post('/owner/chat/send', [OwnerController::class, 'sendMessage'])->name('owner.chat.send');

// Owner Notification Routes
Route::get('/owner/notifications', [OwnerController::class, 'getNotifications'])->name('owner.notifications');
Route::post('/owner/notifications/{id}/read', [OwnerController::class, 'markNotificationAsRead'])->name('owner.notifications.read');
Route::post('/owner/notifications/read-all', [OwnerController::class, 'markAllNotificationsAsRead'])->name('owner.notifications.read-all');

// Owner Reports Route
Route::get('/owner/reports', [OwnerController::class, 'OwnerReports'])->name('owner.reports');

Route::get('/client/booking', [ClientController::class, 'ClientBooking'])->name('client.booking');
Route::post('/client/booking/process', [ClientController::class, 'processBooking'])->name('client.booking.process');
Route::post('/client/booking/payment', [ClientController::class, 'processPayment'])->name('client.booking.payment');
Route::get('/client/bookings', [ClientController::class, 'ClientBookings'])->name('client.bookings');
Route::get('/client/bookings/details/{id}', [ClientController::class, 'getClientBookingDetails'])->name('client.bookings.details');
Route::post('/client/bookings/cancel/{id}', [ClientController::class, 'cancelBooking'])->name('client.bookings.cancel');
Route::post('/client/bookings/delete/{id}', [ClientController::class, 'deleteBooking'])->name('client.bookings.delete');
Route::get('/client/findingapartment', [ClientController::class, 'ClientFindingApartment'])->name('client.findingapartment');
Route::post('/client/inquiry', [ClientController::class, 'submitInquiry'])->name('client.inquiry.submit');
Route::get('/client/inquiry', [ClientController::class, 'ClientInquiry'])->name('client.inquiry');
Route::post('/client/inquiry/reply', [ClientController::class, 'replyToInquiry'])->name('client.inquiry.reply');
Route::get('/client/account', [ClientController::class, 'ClientAccount'])->name('client.account');
Route::post('/client/account/update', [ClientController::class, 'updateProfile'])->name('client.account.update');
Route::get('/client/rental', [ClientController::class, 'ClientRental'])->name('client.rental');

Route::get('/', [ClientController::class, 'ClientLandingPage'])->name('landing');