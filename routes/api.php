<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KartablController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProvinceCitiesController;
use App\Http\Controllers\MelkinuSalingController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ShoppingController;
use App\Http\Controllers\SMSController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SailingController;
use App\Http\Controllers\OfficersController;

    Route::prefix("tickets")->group(function(){
        Route::post("sendTicket", [TicketController::class, "store"]);
        Route::get("fetchTickets", [TicketController::class, "fetch"]);
        Route::patch("updateStatus", [TicketController::class, "updateStatus"]);
    });


    Route::prefix("officers")->group(function(){
        Route::post("register", [MelkinuSalingController::class, "register"])->middleware("sailing.register");
        Route::get("saleRequests", [MelkinuSalingController::class, 'read'])->middleware("sailing.read");
        Route::patch("updateStatus", [MelkinuSalingController::class, "update_status"])->middleware("sailing.update");
        Route::delete("saleRefer", [MelkinuSalingController::class, "refer"])->middleware("sailing.refer");
        Route::delete("deleteRefer", [MelkinuSalingController::class, "delete_refer"]);
        Route::get("saleDocs", [MelkinuSalingController::class, "upload_docs"]);

        Route::post("shoppingRequest", [ShoppingController::class, "register"])->middleware("shopping.register");
        Route::post("uploadShoppingDocs", [ShoppingController::class, "uploadDocs"])->middleware("shopping.upload");
        Route::post("referShopping", [ShoppingController::class, "refer"])->middleware("shopping.refer");
        Route::get("fetchShoppingData", [ShoppingController::class, "fetchData"])->middleware("shopping.read");

        Route::get("getOfficers", [OfficersController::class, "get_data"])->middleware("officer.read");
        Route::delete("deleteOfficer", [OfficersController::class, "delete_officer"])->middleware("officer.delete");
        Route::patch("updateOfficer", [OfficersController::class, "update_officer"])->middleware("officer.update");
        Route::post("registerOfficer", [OfficersController::class, "register_officer"])->middleware("officer.register");
    });

    Route::prefix("regions")->group(function(){
        Route::post("register", [ProvinceCitiesController::class, "register"]);
        Route::get("fetchProvinces", [ProvinceCitiesController::class, "fetchProvince"]);
        Route::patch("updateProvinces", [ProvinceCitiesController::class, "updateProvince"]);
        Route::delete("deleteProvinces", [ProvinceCitiesController::class, "deleteProvince"]);
    });

    Route::prefix("users")->group(function(){
        Route::post("login", [AuthController::class, "login"]);
        Route::post("logout", [AuthController::class, "logout"]);
        Route::post("register", [AuthController::class, "register"]);
    });

    Route::prefix("kartabl")->group(function(){
        Route::post("register", [KartablController::class, "register"]);
        Route::get("fetchData", [KartablController::class, "fetchData"]);
        Route::get("updateData", [KartablController::class, "updateData"]);
    });

    Route::prefix("sms")->group(function(){
        Route::post("sendOPT", [SMSController::class, "sendOPTMessage"]);
        Route::get("checkOPT", [SMSController::class, "checkOPT"]);
    });

    Route::get("/test", function(){
        return "ldjf;ajsfd";
    });

    // News Routes
    Route::get('/news', [NewsController::class, 'index']);
    Route::get('/news/{id}', [NewsController::class, 'show']);
    Route::post('/news', [NewsController::class, 'store']);
    Route::patch('/news/{id}', [NewsController::class, 'update']);
    Route::delete('/news/{id}', [NewsController::class, 'destroy']);

    // Blog Routes
    Route::get('/blog', [BlogController::class, 'index']);
    Route::get('/blog/{id}', [BlogController::class, 'show']);
    Route::post('/blog', [BlogController::class, 'store']);
    Route::patch('/blog/{id}', [BlogController::class, 'update']);
    Route::delete('/blog/{id}', [BlogController::class, 'destroy']);

    // Sailing Cases Routes
    Route::get('/sailing/cases/main', [SailingController::class, 'indexCases']);
    Route::get('/sailing/cases/kartabl', [SailingController::class, 'showCase']);
    Route::post('/sailing/cases', [SailingController::class, 'storeCase']);
    Route::patch('/sailing/cases/{id}', [SailingController::class, 'updateCase']);
    Route::delete('/sailing/cases/{id}', [SailingController::class, 'destroyCase']);

    // Sailing Requests Routes
    Route::post('/sailing/requests', [SailingController::class, 'storeRequest']);

    // Sailing Workflows Routes
    Route::patch('/sailing/workflows', [SailingController::class, 'updateWorkFlow']);
