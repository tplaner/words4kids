# Words4Kids

A kid-friendly word guessing game built with Laravel and Svelte, similar to Wordle but with customizable word lengths and number of attempts.

## Game Overview

Words4Kids is an educational word game designed for children that allows players to:

- Choose word lengths from 3 to 15 letters
- Set the number of attempts (typically word length + 1)
- Guess words with visual feedback:
  - **Green**: Correct letter in the correct position
  - **Yellow**: Correct letter in the wrong position
  - **Gray**: Letter not in the word
- Use an interactive on-screen keyboard that updates based on your guesses

The game uses a comprehensive word database (Collins Scrabble Words 2019) to validate guesses and provide random target words.

## Technology Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Svelte with Laravel Mix
- **Database**: MySQL/SQLite for word storage
- **Styling**: CSS with responsive design

## Installation & Setup

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite database

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone git@github.com:tplaner/words4kids.git
   cd words4kids
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database setup**
   - Configure your database connection in `.env`
   - Run migrations:
     ```bash
     php artisan migrate
     ```

6. **Seed the word database**
   ```bash
   php artisan seed:words
   ```

## Running the Application

### Development Mode

1. **Start the Laravel development server**
   ```bash
   php artisan serve
   ```
   This will start the server at `http://localhost:8000`

2. **Build and watch frontend assets**
   ```bash
   npm run dev
   ```
   For development with auto-reload:
   ```bash
   npm run watch
   ```

3. **Open your browser** and navigate to `http://localhost:8000`

### Production Build

For production deployment:
```bash
npm run production
```

## How to Play

1. Open the game in your browser
2. Choose your preferred word length (3-15 letters)
3. Set the number of attempts you'd like
4. Start guessing words using the on-screen keyboard or your physical keyboard
5. Use the color feedback to guide your next guesses:
   - Green squares mean the letter is correct and in the right position
   - Yellow squares mean the letter is in the word but in the wrong position
   - Gray squares mean the letter is not in the word at all
6. Try to guess the word within your chosen number of attempts!

## API Endpoints

- `POST /api/words/random` - Get a random word of specified length
- `POST /api/words/valid` - Validate if a word exists in the database

## Features

- Customizable game difficulty (word length and attempts)
- Interactive keyboard with visual feedback
- Responsive design for different screen sizes
- Word validation against a comprehensive dictionary
- Clean, kid-friendly interface

## Contributing

Feel free to submit issues and pull requests to improve the game!
