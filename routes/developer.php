<?php

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;

Route::get('clear-cache', function () {
    abort_if(Gate::denies('clear_cache'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::get('link-storage', function () {
    abort_if(Gate::denies('link_storage'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::get('site-optimize', function () {
    abort_if(Gate::denies('site_optimize'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::get('migration', function () {
    abort_if(Gate::denies('db_migration'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::get('migration-fresh', function () {
    abort_if(Gate::denies('db_migration_fresh'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});

Route::get('backup', function () {
    abort_if(Gate::denies('backup_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::get('backup/create', function () {
    abort_if(Gate::denies('backup_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::delete('backup/delete', function () {
    abort_if(Gate::denies('backup_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
Route::get('restore', function () {
    abort_if(Gate::denies('backup_restore'), Response::HTTP_FORBIDDEN, '403 Forbidden');
});
