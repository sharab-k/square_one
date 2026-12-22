<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/our-work', [PageController::class, 'ourwork'])->name('ourwork');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/why-us', [PageController::class, 'whyus'])->name('whyus');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/enterprise', [PageController::class, 'enterprise'])->name('enterprise');
Route::get('/services/ai-automation', [PageController::class, 'aiAutomation'])->name('services.ai-automation');
Route::get('/services/web-design', [PageController::class, 'webDesign'])->name('services.web-design');
Route::get('/services/graphic-design', [PageController::class, 'graphicDesign'])->name('services.graphic-design');
Route::get('/services/video-editing', [PageController::class, 'videoEditing'])->name('services.video-editing');
Route::get('/services/app-development', [PageController::class, 'appDevelopment'])->name('services.app-development');
Route::get('/services/marketing', [PageController::class, 'marketing'])->name('services.marketing');
Route::get('/work/ai-automation-system', [PageController::class, 'aiAutomationSystem'])->name('work.ai-automation-system');
Route::get('/work/ai-lead-management-system', [PageController::class, 'aiLeadManagementSystem'])->name('work.ai-lead-management-system');
Route::get('/work/core-engine', [PageController::class, 'coreEngine'])->name('work.core-engine');
Route::get('/work/management-portal', [PageController::class, 'managementPortal'])->name('work.management-portal');
Route::get('/work/nexusflow-business-management', [PageController::class, 'nexusflowBusinessManagement'])->name('work.nexusflow-business-management');


