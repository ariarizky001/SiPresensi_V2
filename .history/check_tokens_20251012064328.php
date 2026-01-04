<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Laravel\Sanctum\PersonalAccessToken;
use App\Models\User;

echo "Checking Personal Access Tokens\n";
echo "==============================\n\n";

// Get all tokens with user info
$tokens = PersonalAccessToken::with('tokenable')
    ->orderBy('created_at', 'desc')
    ->get();

echo "Total tokens: " . $tokens->count() . "\n\n";

// Group by user
$tokensByUser = $tokens->groupBy('tokenable_id');

foreach ($tokensByUser as $userId => $userTokens) {
    $user = User::find($userId);
    $userName = $user ? $user->name : 'Unknown User';
    
    echo "User: {$userName} (ID: {$userId})\n";
    echo "Tokens: " . $userTokens->count() . "\n";
    
    foreach ($userTokens as $token) {
        $lastUsed = $token->last_used_at ? $token->last_used_at->format('Y-m-d H:i:s') : 'Never used';
        $created = $token->created_at->format('Y-m-d H:i:s');
        $status = $token->last_used_at ? 'Used' : 'Unused';
        
        echo "  - {$token->name} | Created: {$created} | Last Used: {$lastUsed} | Status: {$status}\n";
    }
    echo "\n";
}

// Check unused tokens
$unusedTokens = $tokens->whereNull('last_used_at');
echo "Unused tokens: " . $unusedTokens->count() . "\n";

// Check tokens older than 30 days
$oldTokens = $tokens->filter(function($token) {
    return $token->created_at->diffInDays(now()) > 30;
});
echo "Tokens older than 30 days: " . $oldTokens->count() . "\n";

echo "\nAnalysis Complete!\n";
