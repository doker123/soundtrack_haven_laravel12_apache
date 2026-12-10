<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\TrackController;
use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BanAppealController as AdminBanAppealController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\PlaylistController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SettingsController;
use App\Http\Controllers\Public\AudioStreamController;
use App\Http\Controllers\Public\BanController as PublicBanController;
use App\Http\Controllers\Public\AlbumController as PublicAlbumController;
use App\Http\Controllers\Public\AuthorController as PublicAuthorController;
use App\Http\Controllers\Public\HistoryController;
use App\Http\Controllers\Public\FavoriteController;
use App\Http\Controllers\Public\SearchController;


Route::get("/", [HomeController::class, "index"])->name("home");
Route::get("/tracks/{track}/stream", [AudioStreamController::class, "stream"])->name("tracks.stream");
Route::get("/agreement", fn () => view("public.agreement"))->name("agreement");
Route::get("authors/{author}", [PublicAuthorController::class, "show"])->name("public.authors.show");
Route::get("albums/{album}", [PublicAlbumController::class, "show"])->name("public.albums.show");

Route::middleware("guest")->group(function () {
    Route::get("/login", [AuthController::class, "showLogin"])->name("login");
    Route::post("/login", [AuthController::class, "login"]);

    Route::get("/register", [AuthController::class, "showRegister"])->name("register",);
    Route::post("/register", [AuthController::class, "register"]);
});

Route::prefix("public")
    ->name("public.")
    ->middleware("auth")
    ->group(function () {
        Route::post("/logout", [AuthController::class, "logout"])->name("logout",);

        Route::get("/search", [SearchController::class, "index"])->name("search");

        Route::get("/favorites", [FavoriteController::class, "index"])->name("favorites.index",);

        Route::post("/favorites/{track}/toggle", [FavoriteController::class,"toggle",])->name("favorites.toggle");

        Route::get("playlists", [PlaylistController::class, "index"])->name("playlists.index");
        Route::get("playlists/create", [PlaylistController::class, "create"])->name("playlists.create");
        Route::post("playlists", [PlaylistController::class, "store"])->name("playlists.store");
        Route::get("playlists/{playlist}", [PlaylistController::class, "show"])->name("playlists.show");
        Route::get("playlists/{playlist}/edit", [PlaylistController::class, "edit"])->name("playlists.edit");
        Route::post("playlists/{playlist}/update", [PlaylistController::class, "update"])->name("playlists.update");
        Route::post("playlists/{playlist}/delete", [PlaylistController::class, "destroy"])->name("playlists.destroy");

        Route::post("playlists/{playlist}/tracks", [PlaylistController::class, "addTrack"])->name("playlists.tracks.add");
        Route::post("playlists/{playlist}/tracks/{track}/remove", [PlaylistController::class, "removeTrack"])->name("playlists.tracks.remove");

        Route::get("/settings", [SettingsController::class, "edit"])->name("settings.edit");
        Route::post("/settings/name", [SettingsController::class, "updateName"])->name("settings.name.update");
        Route::post("/settings/email", [SettingsController::class, "updateEmail"])->name("settings.email.update");
        Route::post("/settings/avatar", [SettingsController::class, "updateAvatar"])->name("settings.avatar.update");
        Route::post("/settings/avatar/delete", [SettingsController::class, "deleteAvatar"])->name("settings.avatar.delete");
        Route::post("/settings/password", [SettingsController::class, "updatePassword"])->name("settings.password.update");

        Route::post("/tracks/{track}/listen", [AudioStreamController::class, "recordHistory"])->name("tracks.listen");

        Route::get("banned", [PublicBanController::class, "show"])->name("ban.show");
        Route::post("banned/appeal", [PublicBanController::class, "appeal"])->name("ban.appeal");

        Route::get("history", [HistoryController::class, "index"])->name("history.index");

        Route::post("/tracks/{track}/listen", [AudioStreamController::class,"recordHistory",])->name("tracks.listen");

        Route::get("banned", [PublicBanController::class, "show"])->name("ban.show",);
        Route::post("banned/appeal", [PublicBanController::class,"appeal",])->name("ban.appeal");

        Route::get("history", [HistoryController::class, "index"])->name("history.index",);
    });

Route::prefix("admin")
    ->name("admin.")
    ->middleware(["auth", "can:admin"])
    ->group(function () {
        Route::get("/", [AdminDashboardController::class, "index"])->name("dashboard");

        Route::get("tracks", [TrackController::class, "index"])->name("tracks.index");
        Route::get("tracks/create", [TrackController::class, "create"])->name("tracks.create");
        Route::post("tracks", [TrackController::class, "store"])->name("tracks.store");
        Route::get("tracks/{track}", [TrackController::class, "show"])->name("tracks.show");
        Route::get("tracks/{track}/edit", [TrackController::class, "edit"])->name("tracks.edit");
        Route::post("tracks/{track}/update", [TrackController::class, "update"])->name("tracks.update");
        Route::post("tracks/{track}/delete", [TrackController::class, "destroy"])->name("tracks.destroy");

        Route::get("authors", [AuthorController::class, "index"])->name("authors.index");
        Route::get("authors/create", [AuthorController::class, "create"])->name("authors.create");
        Route::post("authors", [AuthorController::class, "store"])->name("authors.store");
        Route::get("authors/{author}", [AuthorController::class, "show"])->name("authors.show");
        Route::get("authors/{author}/edit", [AuthorController::class, "edit"])->name("authors.edit");
        Route::post("authors/{author}/update", [AuthorController::class, "update"])->name("authors.update");
        Route::post("authors/{author}/delete", [AuthorController::class, "destroy"])->name("authors.destroy");

        Route::get("albums", [AdminAlbumController::class, "index"])->name("albums.index");
        Route::get("albums/create", [AdminAlbumController::class, "create"])->name("albums.create");
        Route::post("albums", [AdminAlbumController::class, "store"])->name("albums.store");
        Route::get("albums/{album}", [AdminAlbumController::class, "show"])->name("albums.show");
        Route::get("albums/{album}/edit", [AdminAlbumController::class, "edit"])->name("albums.edit");
        Route::post("albums/{album}/update", [AdminAlbumController::class, "update"])->name("albums.update");
        Route::post("albums/{album}/delete", [AdminAlbumController::class, "destroy"])->name("albums.destroy");

        Route::get("users", [UserController::class, "index"])->name("users.index");
        Route::get("users/{user}", [UserController::class, "show"])->name("users.show");
        Route::post("users/{user}/update", [UserController::class, "update"])->name("users.update");
        Route::post("users/{user}/delete", [UserController::class, "destroy"])->name("users.destroy");

        Route::post("users/{user}/ban", [UserController::class, "ban"])->name("users.ban");
        Route::post("users/{user}/unban", [UserController::class, "unban"])->name("users.unban");

        Route::get("appeals", [AdminBanAppealController::class, "index"])->name("appeals.index");
        Route::post("appeals/{appeal}/approve", [AdminBanAppealController::class, "approve"])->name("appeals.approve");
        Route::post("appeals/{appeal}/reject", [AdminBanAppealController::class, "reject"])->name("appeals.reject");
    });
