<?php
    use lib\Route;
    use app\controllers\CrudController;

    Route::get("/",[CrudController::class,'index']);
    Route::post("/add_p",[CrudController::class,'add']);
    Route::get("/remove/:id",[CrudController::class,'delete']);
    Route::get("/edit/:id",[CrudController::class,'edit']);
    Route::post("/edit_p",[CrudController::class, 'editSendchanges']);

    Route::dispatch();
?>