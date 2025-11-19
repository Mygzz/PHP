<?php
session_start();

// Initialize game variables
if (!isset($_SESSION['target_number']) || isset($_POST['new_game'])) {
    startNewGame();
}

// Handle difficulty change
if (isset($_POST['change_difficulty'])) {
    $_SESSION['difficulty'] = $_POST['difficulty'];
    startNewGame();
}

// Process guess
$message = '';
$messageType = '';

if (isset($_POST['guess']) && is_numeric($_POST['guess'])) {
    $userGuess = (int)$_POST['guess'];
    $targetNumber = $_SESSION['target_number'];
    $_SESSION['attempts']++;
    
    if ($userGuess == $targetNumber) {
        $message = "🎉 Congratulations! You guessed the number {$targetNumber} in {$_SESSION['attempts']} attempts!";
        $messageType = 'success';
        $_SESSION['game_won'] = true;
    } elseif ($userGuess < $targetNumber) {
        $message = "📈 Too low! Try a higher number.";
        $messageType = 'error';
    } else {
        $message = "📉 Too high! Try a lower number.";
        $messageType = 'error';
    }
    
    // Check if maximum attempts reached
    if ($_SESSION['attempts'] >= $_SESSION['max_attempts'] && !isset($_SESSION['game_won'])) {
        $message = "💀 Game Over! The number was {$targetNumber}. You've used all your attempts.";
        $messageType = 'error';
        $_SESSION['game_over'] = true;
    }
}

function startNewGame() {
    $difficulty = $_SESSION['difficulty'] ?? 'medium';
    
    switch ($difficulty) {
        case 'easy':
        default:
            $min = 1;
            $max = 50;
            $_SESSION['max_attempts'] = 10;
            break;
        case 'hard':
            $min = 1;
            $max = 200;
            $_SESSION['max_attempts'] = 7;
            break;
        case 'medium':
            $min = 1;
            $max = 100;
            $_SESSION['max_attempts'] = 8;
            break;
    }
    
    $_SESSION['target_number'] = rand($min, $max);
    $_SESSION['attempts'] = 0;
    $_SESSION['min_range'] = $min;
    $_SESSION['max_range'] = $max;
    unset($_SESSION['game_won']);
    unset($_SESSION['game_over']);
}

function getDifficultySettings() {
    $difficulty = $_SESSION['difficulty'] ?? 'medium';
    $settings = [
        'easy' => ['range' => '1-50', 'attempts' => 10],
        'medium' => ['range' => '1-100', 'attempts' => 8],
        'hard' => ['range' => '1-200', 'attempts' => 7]
    ];
    return $settings[$difficulty];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number Guessing Game</title>
    
</head>
<body>
    <div class="game-container">
        <h1>🎯 Number Guessing Game</h1>
        
        <!-- Difficulty Selector -->
        <form method="post" class="difficulty-selector">
            <button type="submit" name="change_difficulty" value="easy" 
                    class="difficulty-btn <?= ($_SESSION['difficulty'] ?? 'medium') == 'easy' ? 'active' : '' ?>">
                Easy (1-50, 10 attempts)
            </button>
            <button type="submit" name="change_difficulty" value="medium" 
                    class="difficulty-btn <?= ($_SESSION['difficulty'] ?? 'medium') == 'medium' ? 'active' : '' ?>">
                Medium (1-100, 8 attempts)
            </button>
            <button type="submit" name="change_difficulty" value="hard" 
                    class="difficulty-btn <?= ($_SESSION['difficulty'] ?? 'medium') == 'hard' ? 'active' : '' ?>">
                Hard (1-200, 7 attempts)
            </button>
            <input type="hidden" name="difficulty" id="difficulty" value="<?= $_SESSION['difficulty'] ?? 'medium' ?>">
        </form>
        
        <!-- Game Information -->
        <?php
        $settings = getDifficultySettings();
        ?>
        <div class="info message">
            <p>I'm thinking of a number between <?= $settings['range'] ?>.</p>
            <p>You have <?= $settings['attempts'] ?> attempts to guess it!</p>
        </div>
        
        <!-- Attempts Counter -->
        <div class="attempts">
            Attempts: <?= $_SESSION['attempts'] ?> / <?= $_SESSION['max_attempts'] ?>
        </div>
        
        <!-- Message Display -->
        <?php if ($message): ?>
            <div class="message <?= $messageType ?>">
                <?= $message ?>
            </div>
        <?php endif; ?>
        
        <!-- Game Form -->
        <?php if (!isset($_SESSION['game_won']) && !isset($_SESSION['game_over'])): ?>
            <form method="post">
                <div class="form-group">
                    <label for="guess">Enter your guess:</label>
                    <input type="number" 
                           id="guess" 
                           name="guess" 
                           min="<?= $_SESSION['min_range'] ?>" 
                           max="<?= $_SESSION['max_range'] ?>" 
                           required 
                           autofocus>
                </div>
                <button type="submit">Submit Guess</button>
            </form>
        <?php endif; ?>
        
        <!-- New Game Button -->
        <form method="post">
            <button type="submit" name="new_game" value="1" class="new-game-btn">🔄 Start New Game</button>
        </form>
        
        <!-- Game Statistics -->
        <div style="margin-top: 20px; text-align: center; color: #666;">
            <p><strong>How to play:</strong> Guess the secret number within the given range using the fewest attempts possible!</p>
            <p>After each guess, you'll get feedback whether your guess was too high or too low.</p>
        </div>
    </div>

    <script>
        // Auto-focus on input field
        document.getElementById('guess')?.focus();
        
        // Update hidden difficulty input when buttons are clicked
        document.querySelectorAll('.difficulty-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('difficulty').value = this.value;
            });
        });
        
        // Prevent form resubmission on page refresh
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>