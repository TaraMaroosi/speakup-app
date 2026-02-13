<?php
use App\Models\User;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\LevelTestController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [UserController::class, 'login']);
Route::post('/signup', [UserController::class, 'register']);

Route::post('/courses', [CourseController::class, 'store']);
Route::get('/courses', [CourseController::class, 'list']);
Route::get('/courses/{id}', [CourseController::class, 'show']);
Route::delete('/courses/{id}', [CourseController::class, 'delete']);
Route::put('/courses/{id}', [CourseController::class, 'update']);

Route::post('/langueges', [LanguageController::class, 'store']);
Route::get('/langueges', [LanguageController::class, 'list']);
Route::get('/langueges/{id}', [LanguageController::class, 'show']);
Route::delete('/langueges/{id}', [LanguageController::class, 'delete']);
Route::put('/langueges/{id}', [LanguageController::class, 'update']);

Route::post('/Exercises', [ExerciseController::class, 'store']);
Route::get('/Exercises', [ExerciseController::class, 'list']);
Route::get('/Exercises/{id}', [ExerciseController::class, 'show']);
Route::delete('/Exercises/{id}', [ExerciseController::class, 'delete']);
Route::put('/Exercises/{id}', [ExerciseController::class, 'update']);

Route::post('/question', [QuestionController::class, 'store']);
Route::get('/question', [QuestionController::class, 'list']);
Route::get('/question/{id}', [QuestionController::class, 'show']);
Route::delete('/question/{id}', [QuestionController::class, 'delete']);
Route::put('/question/{id}', [QuestionController::class, 'update']);

Route::post('/leveltest', [LevelTestController::class, 'store']);
Route::get('/leveltest', [LevelTestController::class, 'list']);
Route::get('/leveltest/{id}', [LevelTestController::class, 'show']);
Route::delete('/leveltest/{id}', [LevelTestController::class, 'delete']);
Route::put('/leveltest/{id}', [LevelTestController::class, 'update']);



Route::post('/test-update-user', function(Request $request) {

    $user = User::find(1);

    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('profile', 'public');
        $user->profile_photo_path = $path;
        $user->save();
    }

    return response()->json([
        'message' => 'user updated',
        'new_photo' => $user->profile_photo_path
    ]);
});