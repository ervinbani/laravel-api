<?php

use Coderflex\LaravelTicket\Http\Controllers\TicketApiController;
use Coderflex\LaravelTicket\Http\Middleware\VerifyApiToken;
use Illuminate\Support\Facades\Route;

Route::prefix('api/tickets')
    ->middleware(VerifyApiToken::class)
    ->group(function () {
        Route::get('/', [TicketApiController::class, 'index']);
        Route::patch('/{id}/close', [TicketApiController::class, 'close']);
    });
