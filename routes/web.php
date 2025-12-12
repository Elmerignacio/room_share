<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientController_new;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Email/password login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::get('/tenant-register', [AuthController::class, 'showTenantRegisterForm'])->name('tenant.register');
Route::get('/landlord-register', [AuthController::class, 'showLandlordRegisterForm'])->name('landlord.register');
Route::post('/landlord-register', [AuthController::class, 'registerLandlord'])->name('landlord.register.store');
Route::post('/tenant-register', [AuthController::class, 'registerTenant'])->name('tenant.register.store');

// Email existence check route
Route::post('/check-email', function (Request $request) {
    $email = $request->input('email');
    $exists = DB::table('users')->where('email', $email)->exists();
    return response()->json(['exists' => $exists]);
});

Route::post('/login', [AuthController::class, 'login']);

// Test route for debugging profile update issue
Route::get('/test-update', function () {
    try {
        // Try to update a user record
        $result = DB::table('users')->where('user_id', 1)->update([
            'name' => 'Test User Updated',
            'updated_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Update successful',
            'result' => $result
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Update failed: ' . $e->getMessage()
        ]);
    }
});

// Admin Routes



Route::get('/admin/dashboard', [AdminController::class, 'AdDashboard'])->name('admin.dashboard');
Route::get('/admin/apartment', [AdminController::class, 'AdApartment'])->name('admin.apartment');
Route::get('/admin/application', [AdminController::class, 'AdminApplication'])->name('admin.application');
Route::get('/admin/bookings/details/{bookingId}', [AdminController::class, 'getBookingDetails'])->name('admin.bookings.details');
Route::post('/admin/bookings/update/{bookingId}', [AdminController::class, 'updateBookingStatus'])->name('admin.bookings.update');
Route::get('/admin/applications/details/{applicationId}', [AdminController::class, 'getApplicationDetails'])->name('admin.applications.details');
Route::post('/admin/applications/update/{applicationId}', [AdminController::class, 'updateApplicationStatus'])->name('admin.applications.update');
Route::get('/admin/applications/export-contract-pdf/{applicationId}', [AdminController::class, 'exportContractAsPdf'])->name('admin.applications.export-contract-pdf');
Route::get('/admin/rentals', [AdminController::class, 'AdRental'])->name('admin.rental');
Route::get('/admin/review', [AdminController::class, 'AdReviewClient'])->name('admin.reviewclient');
Route::get('/admin/users', [AdminController::class, 'AdUsers'])->name('admin.users');
Route::get('/admin/users/{id}/details', [AdminController::class, 'getUserDetails'])->name('admin.users.details');
Route::get('/admin/createaccount', [AdminController::class, 'AdLandlordAccount'])->name('admin.createlandlordaccount');
Route::post('/admin/createaccount', [AdminController::class, 'AdLandlordAcc'])->name('admin.landlord.store');
Route::post('/properties/approve/{id}', [AdminController::class, 'approve'])->name('properties.approve');
Route::post('/admin/users/approve/{id}', [AdminController::class, 'approveUser'])->name('admin.users.approve');
Route::post('/admin/users/reject/{id}', [AdminController::class, 'rejectUser'])->name('admin.users.reject');
Route::get('/admin/chat', [AdminController::class, 'AdChat'])->name('admin.chat');
Route::post('/admin/chat/send', [AdminController::class, 'sendMessage'])->name('admin.chat.send');
Route::get('/admin/notifications', [AdminController::class, 'getNotifications'])->name('admin.notifications');
Route::post('/admin/notifications/{notificationId}/read', [AdminController::class, 'markNotificationAsRead'])->name('admin.notifications.read');
Route::post('/admin/notifications/read-all', [AdminController::class, 'markAllNotificationsAsRead'])->name('admin.notifications.read-all');

// Admin Reports Route
Route::get('/admin/reports', [AdminController::class, 'AdminReports'])->name('admin.reports');
Route::get('/admin/requestvisit', [AdminController::class, 'Adrequestvisit'])->name('admin.requestvisit');
Route::get('/admin/visit-request/details/{requestId}', [AdminController::class, 'getVisitRequestDetails'])->name('admin.visit-request.details');
Route::post('/admin/visit-request/update/{requestId}', [AdminController::class, 'updateVisitRequestStatus'])->name('admin.visit-request.update');
// Admin Payment Routes
Route::get('/admin/payment', [AdminController::class, 'AdPayment'])->name('admin.payment');
Route::post('/admin/applications/approve-payment/{applicationId}', [AdminController::class, 'approveApplicationPayment'])->name('admin.applications.approve-payment');
Route::post('/admin/bookings/approve-payment/{bookingId}', [AdminController::class, 'approveBookingPayment'])->name('admin.bookings.approve-payment');
Route::post('/admin/applications/reject-payment/{applicationId}', [AdminController::class, 'rejectApplicationPayment'])->name('admin.applications.reject-payment');
Route::post('/admin/bookings/reject-payment/{bookingId}', [AdminController::class, 'rejectBookingPayment'])->name('admin.bookings.reject-payment');
Route::get('/admin/get-landlord-gcash-details/{paymentId}/{type}', [AdminController::class, 'getLandlordGcashDetails'])->name('admin.get-landlord-gcash-details');
Route::post('/admin/remittance/{type}/{paymentId}', [AdminController::class, 'handleRemittance'])->name('admin.remittance');
Route::get('/admin/remittance/{type}/{paymentId}', [AdminController::class, 'getAdminRemittanceDetails'])->name('admin.remittance.details');

// Add routes for admin user details
Route::get('/admin/userdetails', [AdminController::class, 'AdminUserDetails'])->name('admin.userdetails');
Route::post('/admin/userdetails/update', [AdminController::class, 'updateAdminProfile'])->name('admin.userdetails.update');
Route::post('/admin/userdetails/change-password', [AdminController::class, 'changeAdminPassword'])->name('admin.change.password');
Route::post('/admin/userdetails/avatar', [AdminController::class, 'updateAdminAvatar'])->name('admin.userdetails.avatar');

Route::get('/owner/dashboard', [OwnerController::class, 'OwnerDashboard'])->name('owner.dashboard');
Route::get('/owner/properties', [OwnerController::class, 'OwnerProperty'])->name('owner.property');
Route::get('/landlord/application', [OwnerController::class, 'LandlordApplication'])->name('landlord.application');
Route::get('/owner/applications/details/{applicationId}', [OwnerController::class, 'getApplicationDetails'])->name('owner.applications.details');
Route::post('/owner/applications/update/{applicationId}', [OwnerController::class, 'updateApplicationStatus'])->name('owner.applications.update');
Route::post('/owner/properties/store', [OwnerController::class, 'store'])->name('properties.store');
Route::post('/owner/properties/update/{propertyId}', [OwnerController::class, 'update'])->name('properties.update');
Route::post('/update-property-image', [OwnerController::class, 'updateImage']);
Route::post('/add-more-images', [OwnerController::class, 'addMoreImages'])->name('properties.addMoreImages');
Route::post('/delete-property-image', [OwnerController::class, 'deleteImage'])->name('properties.deleteImage');
Route::get('/owner/rentals', [OwnerController::class, 'OwnerRental'])->name('owner.rental');
Route::post('/dismiss-property-notification', [OwnerController::class, 'dismissPropertyNotification'])->name('owner.dismiss.property.notification');

// Add this new route for deleting completed rentals
Route::post('/owner/rentals/delete/{applicationId}', [OwnerController::class, 'deleteCompletedRental'])->name('owner.rentals.delete');

// Add this new route for owner user details
Route::get('/owner/userdetails', [OwnerController::class, 'OwnerUserDetails'])->name('owner.userdetails');
Route::post('/owner/userdetails/update', [OwnerController::class, 'updateOwnerProfile'])->name('owner.userdetails.update');
Route::post('/owner/userdetails/change-password', [OwnerController::class, 'changeOwnerPassword'])->name('owner.change.password');
Route::get('/owner/check-gcash', [OwnerController::class, 'checkGcashDetails'])->name('owner.check.gcash');
Route::get('/owner/gcash-payments', [OwnerController::class, 'gcashPaymentDetails'])->name('owner.gcash.payments');
Route::post('/owner/gcash-payments/verify/{applicationId}', [OwnerController::class, 'verifyGcashPayment'])->name('owner.gcash.verify');
Route::post('/owner/gcash-payments/reject/{applicationId}', [OwnerController::class, 'rejectGcashPayment'])->name('owner.gcash.reject');
Route::post('/owner/gcash-payments/confirm/{applicationId}', [OwnerController::class, 'confirmGcashPayment'])->name('owner.gcash.confirm');

// Owner Chat Routes
Route::get('/owner/chat/{admin_name?}', [OwnerController::class, 'OwnerChat'])->name('owner.chat');
Route::post('/owner/chat/send', [OwnerController::class, 'sendMessage'])->name('owner.chat.send');

// Owner Notification Routes
Route::get('/owner/notifications', [OwnerController::class, 'getNotifications'])->name('owner.notifications');
Route::post('/owner/notifications/{notificationId}/read', [OwnerController::class, 'markNotificationAsRead'])->name('owner.notifications.read');
Route::post('/owner/notifications/read-all', [OwnerController::class, 'markAllNotificationsAsRead'])->name('owner.notifications.read-all');

// Owner Reports Route
Route::get('/owner/reports', [OwnerController::class, 'OwnerReports'])->name('owner.reports');

// Owner Contract PDF Export Route
Route::get('/owner/applications/export-contract-pdf/{applicationId}', [OwnerController::class, 'exportContractAsPdf'])->name('owner.applications.export-contract-pdf');

Route::get('/client/booking', [ClientController::class, 'ClientBooking'])->name('client.booking');
Route::post('/client/booking/process', [ClientController::class, 'processBooking'])->name('client.booking.process');
Route::post('/client/booking/payment', [ClientController::class, 'processPayment'])->name('client.booking.payment');
Route::get('/client/bookings', [ClientController::class, 'ClientBookings'])->name('client.bookings');
Route::get('/client/bookings/details/{bookingId}', [ClientController::class, 'getClientBookingDetails'])->name('client.bookings.details');
Route::post('/client/bookings/cancel/{bookingId}', [ClientController::class, 'cancelBooking'])->name('client.bookings.cancel');
Route::post('/client/bookings/delete/{bookingId}', [ClientController::class, 'deleteBooking'])->name('client.bookings.delete');
Route::get('/client/findingapartment', [ClientController::class, 'ClientFindingApartment'])->name('client.findingapartment');
Route::post('/client/inquiry', [ClientController::class, 'submitInquiry'])->name('client.inquiry.submit');
Route::get('/client/inquiry', [ClientController::class, 'inquiry'])->name('client.inquiry');
Route::post('/client/inquiry/reply', [ClientController_new::class, 'replyToInquiry'])->name('client.inquiry.reply');
Route::get('/client/account', [ClientController::class, 'ClientAccount'])->name('client.account');
Route::post('/client/account/update', [ClientController::class, 'updateProfile'])->name('client.account.update');
Route::get('/client/applications', [ClientController::class, 'ClientApplications'])->name('client.applications');
Route::get('/client/applications/details/{applicationId}', [ClientController::class, 'getApplicationDetails'])->name('client.applications.details');
Route::post('/client/applications/update/{applicationId}', [ClientController::class, 'updateApplication'])->name('client.applications.update');
Route::post('/client/applications/submit', [ClientController::class, 'submitApplication'])->name('client.applications.submit');
Route::post('/client/applications/accept-contract/{applicationId}', [ClientController::class, 'acceptContract'])->name('client.applications.accept-contract');
Route::post('/client/applications/process-payment/{applicationId}', [ClientController::class, 'processApplicationPayment'])->name('client.applications.process-payment');
Route::post('/client/applications/e-sign-contract/{applicationId}', [ClientController::class, 'eSignContract'])->name('client.applications.e-sign-contract');
Route::get('/client/applications/export-contract-pdf/{applicationId}', [ClientController::class, 'exportContractAsPdf'])->name('client.applications.export-contract-pdf');
Route::get('/client/test-pdf', [ClientController::class, 'testPdf'])->name('client.test.pdf');
Route::get('/client/test-simple-pdf', [ClientController::class, 'testSimplePdf'])->name('client.test.simple.pdf');
Route::get('/client/report-problem', [ClientController::class, 'ClientReportProblem'])->name('client.report.problem');
Route::post('/client/report-problem/submit', [ClientController::class, 'submitReportProblem'])->name('client.report.problem.submit');
Route::get('/client/report-problem/details/{reportId}', [ClientController::class, 'getReportDetails'])->name('client.report.problem.details');
Route::get('/client/rental', [ClientController::class, 'ClientRental'])->name('client.rental');
Route::get('/client/visit-requests', [ClientController::class, 'ClientVisitRequests'])->name('client.visit.requests');
Route::get('/client/visit-requests/details/{requestId}', [ClientController::class, 'getClientVisitRequestDetails'])->name('client.visit.requests.details');
Route::post('/client/visit/submit', [ClientController::class, 'submitVisitRequest'])->name('client.visit.submit');
Route::post('/client/continue-renting', [ClientController::class, 'continueRenting'])->name('client.continue.renting');
Route::post('/client/applications/update-payment/{applicationId}', [ClientController::class, 'updatePaymentStatus'])->name('client.applications.update-payment');
Route::post('/client-new/applications/update-payment/{applicationId}', [ClientController_new::class, 'updatePaymentStatus'])->name('client-new.applications.update-payment');

// Owner Visit Request Routes
Route::get('/owner/requestvisit', [OwnerController::class, 'OwnerRequestVisit'])->name('owner.requestvisit');
Route::get('/owner/visit-request/details/{requestId}', [OwnerController::class, 'getOwnerVisitRequestDetails'])->name('owner.visit-request.details');
Route::post('/owner/visit-request/update/{requestId}', [OwnerController::class, 'updateOwnerVisitRequestStatus'])->name('owner.visit-request.update');
Route::get('/owner/reportproblem', [OwnerController::class, 'reportproblem'])->name('owner.reportproblem');
Route::get('/owner/report-problem/details/{reportId}', [OwnerController::class, 'getReportDetails'])->name('owner.report.problem.details');
Route::post('/owner/report-problem/update/{reportId}', [OwnerController::class, 'updateReportStatus'])->name('owner.report.problem.update');
Route::post('/owner/applications/save-landlord-signature/{applicationId}', [OwnerController::class, 'saveLandlordSignature'])->name('owner.applications.save-landlord-signature');

Route::get('/', [ClientController::class, 'ClientLandingPage'])->name('landing');
