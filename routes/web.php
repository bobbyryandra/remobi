<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PayrollPeriodController;
use App\Http\Controllers\PayrollItemController;
use App\Http\Controllers\CrmLeadController;
use App\Http\Controllers\CrmCampaignController;
use App\Http\Controllers\CrmFollowupController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NotificationChannelController;
use App\Http\Controllers\NotificationTemplateController;
use App\Http\Controllers\NotificationLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportScheduleController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DailyAnalyticController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorContractController;
use App\Http\Controllers\VendorSettlementController;
use App\Http\Controllers\VendorSettlementItemController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TaxReportController;
use App\Http\Controllers\CustomerRiskLogController;
use App\Http\Controllers\BlacklistReferenceController;
use App\Http\Controllers\PricingSeasonController;
use App\Http\Controllers\PromoCodeController;
use App\Http\Controllers\CorporateRateController;
use App\Http\Controllers\BookingPricingController;
use App\Http\Controllers\InsuranceClaimController;
use App\Http\Controllers\ClaimDocumentController;
use App\Http\Controllers\ClaimEstimateController;
use App\Http\Controllers\ClaimPaymentController;
use App\Http\Controllers\GpsTrackController;
use App\Http\Controllers\GpsDeviceController;
use App\Http\Controllers\DriverConflictController;
use App\Http\Controllers\FuelPolicyController;
use App\Http\Controllers\InsurancePolicyController;
use App\Http\Controllers\AdvancedAnalyticController;
use App\Http\Controllers\UtilizationReportController;
use App\Http\Controllers\RevenueAnalyticController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\QuotationController;

// Dashboard — dipindah ke grup auth di bawah
Route::get("/landing", fn () => view("landing"))->name("landing");
Route::get("/docs", fn () => view("docs"))->name("docs");

// Auth
Route::get("/login", [\App\Http\Controllers\LoginController::class, "showLoginForm"])->name("login");
Route::post("/login", [\App\Http\Controllers\LoginController::class, "login"]);
Route::get("/auth/reset-password-cover", function () { return view('pages.auth.reset-password-cover'); });
Route::get("/auth/sign-up-cover", function () { return view('pages.auth.sign-up-cover'); });

// Demo autologin — publik, hanya aktif saat DEMO_AUTOLOGIN=true
Route::get('/demo-login', [\App\Http\Controllers\LoginController::class, 'demoLogin'])->name('demo.login');

// Midtrans webhook — publik (notifikasi server-to-server, CSRF di-exempt di bootstrap)
Route::post('/payments/webhook/midtrans', [\App\Http\Controllers\PaymentGatewayController::class, 'webhook'])->name('payments.webhook');

// ===== Protected routes (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboards.sales');
    Route::post("/logout", [\App\Http\Controllers\LoginController::class, "logout"])->name("logout");

// Playbook
Route::get('/docs/playbook', fn () => view('pages.docs.index', [
    'title' => 'Playbook',
    'route' => 'docs/index',
]))->name('docs.playbook');

// Resource Controllers
Route::resource('customers', CustomerController::class);
Route::resource('units', UnitController::class);
Route::resource('drivers', DriverController::class);
Route::resource('packages', PackageController::class);

// Data Export (CSV/Excel/PDF) — MUST be before resource() to avoid {booking} wildcard capture
Route::get('/bookings/export', [BookingController::class, 'exportBookings'])->name('bookings.export');
Route::resource('bookings', BookingController::class);

Route::get('/payments/export', [PaymentController::class, 'exportPayments'])->name('payments.export');
Route::resource('payments', PaymentController::class);

// Payment Gateway — Midtrans
// NOTE: webhook route MUST come before {payment}/midtrans to avoid wildcard capture
Route::post('/payments/{payment}/midtrans', [\App\Http\Controllers\PaymentGatewayController::class, 'createPayment'])->name('payments.midtrans');
Route::get('/payments/{payment}/status', [\App\Http\Controllers\PaymentGatewayController::class, 'status'])->name('payments.status');
Route::resource('contracts', ContractController::class);
Route::resource('inspections', InspectionController::class);
Route::resource('documents', DocumentController::class);
Route::resource('maintenances', MaintenanceController::class);

// P2 - Payroll & CRM
Route::resource('employees', EmployeeController::class);
Route::resource('payroll-periods', PayrollPeriodController::class);
Route::resource('payroll-items', PayrollItemController::class);

// CRM Pipeline - custom routes MUST come before resource()
Route::get('/crm-leads/kanban', [CrmLeadController::class, 'kanban'])->name('crm-leads.kanban');
Route::get('/crm-leads/{lead}/satisfaction', [CrmLeadController::class, 'satisfactionForm'])->name('crm-leads.satisfaction.form');
Route::post('/crm-leads/{lead}/advance', [CrmLeadController::class, 'advanceStage'])->name('crm-leads.advance');
Route::post('/crm-leads/{lead}/lost', [CrmLeadController::class, 'lostLead'])->name('crm-leads.lost');
Route::post('/crm-leads/{lead}/satisfaction', [CrmLeadController::class, 'satisfactionSurvey'])->name('crm-leads.satisfaction');
Route::post('/crm-leads/{lead}/link-quotation', [CrmLeadController::class, 'linkQuotation'])->name('crm-leads.linkQuotation');
Route::post('/crm-leads/{lead}/convert-booking', [CrmLeadController::class, 'convertToBooking'])->name('crm-leads.convertToBooking');

Route::resource('crm-leads', CrmLeadController::class);
Route::resource('crm-campaigns', CrmCampaignController::class);
Route::resource('crm-followups', CrmFollowupController::class);

// P3 - Notifications & Reports
Route::resource('notifications', NotificationController::class);
Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
Route::resource('notification-channels', NotificationChannelController::class);
Route::resource('notification-templates', NotificationTemplateController::class);
Route::resource('notification-logs', NotificationLogController::class)->only(['index', 'show']);

// Report PDF Export — MUST be before resource() to avoid {report} wildcard capture
Route::get('/reports/revenue', [ReportController::class, 'revenueReport'])->name('reports.revenue');
Route::get('/reports/utilization', [ReportController::class, 'utilizationReport'])->name('reports.utilization');
Route::get('/reports/driver', [ReportController::class, 'driverReport'])->name('reports.driver');
Route::get('/reports/customer', [ReportController::class, 'customerReport'])->name('reports.customer');

Route::resource('reports', ReportController::class);
Route::resource('report-schedules', ReportScheduleController::class);
Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show']);
Route::resource('daily-analytics', DailyAnalyticController::class);

// P4 - Vendor Management
Route::resource('vendors', VendorController::class);
Route::resource('vendor-contracts', VendorContractController::class);
Route::resource('vendor-settlements', VendorSettlementController::class);
Route::resource('vendor-settlement-items', VendorSettlementItemController::class);

// P5 - v3 Features
Route::get('/invoices/export', [InvoiceController::class, 'exportInvoices'])->name('invoices.export');
Route::resource('invoices', InvoiceController::class);

// Quotations (Penawaran Harga)
Route::resource('quotations', QuotationController::class);
Route::get('/quotations/{quotation}/pdf', [QuotationController::class, 'pdf'])->name('quotations.pdf');
Route::post('/quotations/{quotation}/convert', [QuotationController::class, 'convertToBooking'])->name('quotations.convert');

// WhatsApp Notifications (Fonnte)
Route::post('/bookings/{booking}/notify', [\App\Http\Controllers\WhatsAppController::class, 'sendBookingNotification'])->name('bookings.notify');
Route::post('/invoices/{invoice}/notify', [\App\Http\Controllers\WhatsAppController::class, 'sendInvoiceNotification'])->name('invoices.notify');
Route::post('/whatsapp/test', [\App\Http\Controllers\WhatsAppController::class, 'testMessage'])->name('whatsapp.test');

// Document PDF (Kontrak + Invoice)
Route::get('/bookings/{booking}/kontrak', [\App\Http\Controllers\DocumentController::class, 'generateKontrak'])->name('bookings.kontrak');
Route::get('/invoices/{invoice}/pdf', [\App\Http\Controllers\DocumentController::class, 'generateInvoice'])->name('invoices.pdf');

Route::resource('tax-reports', TaxReportController::class);
Route::resource('customer-risk-logs', CustomerRiskLogController::class)->only(['index', 'show']);
Route::resource('blacklist-references', BlacklistReferenceController::class);
Route::resource('pricing-seasons', PricingSeasonController::class);
Route::resource('promo-codes', PromoCodeController::class);
Route::resource('corporate-rates', CorporateRateController::class);
Route::resource('booking-pricing', BookingPricingController::class);
Route::resource('insurance-claims', InsuranceClaimController::class);
Route::resource('claim-documents', ClaimDocumentController::class);
Route::resource('claim-estimates', ClaimEstimateController::class);
Route::resource('claim-payments', ClaimPaymentController::class);

// P6 - GPS + Advanced Features
Route::resource('gps-tracks', GpsTrackController::class)->only(['index', 'show']);
Route::resource('gps-devices', GpsDeviceController::class);
Route::resource('driver-conflicts', DriverConflictController::class);
Route::resource('fuel-policies', FuelPolicyController::class);
Route::resource('insurance-policies', InsurancePolicyController::class);
Route::resource('advanced-analytics', AdvancedAnalyticController::class);
Route::resource('utilization-reports', UtilizationReportController::class);
Route::resource('revenue-analytics', RevenueAnalyticController::class);

// P7 - User Management
Route::resource('users', UserController::class);

// Settings
Route::get('/settings', [\App\Http\Controllers\SettingController::class, 'index'])->name('settings.index');
Route::put('/settings', [\App\Http\Controllers\SettingController::class, 'update'])->name('settings.update');

// Profile
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
Route::put('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');

// P8 - Corporate Annual Contracts + Monthly Billing
Route::get('/corporate-contracts/ar-aging', [\App\Http\Controllers\CorporateContractController::class, 'arAging'])->name('corporate-contracts.ar-aging');
Route::resource('corporate-contracts', \App\Http\Controllers\CorporateContractController::class);
Route::post('/corporate-contracts/{booking}/generate-schedule', [\App\Http\Controllers\CorporateContractController::class, 'generateSchedule'])->name('corporate-contracts.generate-schedule');
Route::get('/corporate-contracts/{booking}/amortization-pdf', [\App\Http\Controllers\DocumentController::class, 'generateAmortization'])->name('corporate-contracts.amortization-pdf');

// Fallback
Route::fallback(fn () => response()->view('pages.error.404', [
    'title' => '404 Not Found',
    'route' => 'error/404',
], 404));
});
