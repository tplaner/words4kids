<?php

use App\Models\Word;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/words/valid', function (Request $request) {
    // Get the word and convert to uppercase for case-insensitive matching
    $inputWord = strtoupper(trim($request->input('word', '')));
    
    // Basic validation
    if (empty($inputWord)) {
        return response()->json([
            'isValid' => false, 
            'message' => 'Word parameter is required.',
            'debug' => ['input' => $request->all()]
        ]);
    }
    
    // Check if word exists in database (case-insensitive)
    $wordExists = Word::where('word', $inputWord)->exists();
    
    if ($wordExists) {
        return response()->json([
            'isValid' => true, 
            'message' => 'Is a word.',
            'word' => $inputWord
        ]);
    }
    
    return response()->json([
        'isValid' => false, 
        'message' => 'Not a word.',
        'word' => $inputWord,
        'debug' => [
            'input_received' => $request->input('word'),
            'processed_word' => $inputWord,
            'word_length' => strlen($inputWord)
        ]
    ]);
});

Route::post('/words/random', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'word_length' => 'gt:1|lt:16'
    ]);

    if ($validator->fails()) {
        return response()->json(['type' => 'error', 'message' => 'Word_length must be between 2 and 15 characters.']);
    }

    return response()->json(['word' => Word::where('word_length', intval($request->get('word_length')))->inRandomOrder()->first()]);
});
