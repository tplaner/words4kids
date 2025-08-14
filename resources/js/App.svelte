<script>
	import { onMount } from "svelte";

	let wordToGuessObject = {};
	let wordToGuess = '';

	let TOTAL_LETTERS = 3;
	let TOTAL_TRIES = 4;
	let guesses = [];

	onMount(async () => {
		let totalLetters = parseInt(prompt("How long should the words be?", 3));
		let totalTries = parseInt(prompt("How many tries?", totalLetters + 1));

		setupBoard(totalLetters, totalTries);

		await axios.post('/api/words/random', { word_length: totalLetters }).then(result => {
			wordToGuess = result.data.word.word.toLowerCase();
			wordToGuessObject = result.data.word;

			console.log("word to guess:", wordToGuess);
		});
	});

	function setupBoard(totalLetters, totalTries) {
		TOTAL_LETTERS = totalLetters;
		TOTAL_TRIES = totalTries;

		for (let i = 0; i < TOTAL_TRIES; i++) {
			console.log('here');
			let guess = [];

			for (let j = 0; j < TOTAL_LETTERS; j++) {
				guess.push({ letter: '', state: 'incorrect' });
			}

			guesses.push(guess);
		}

		guesses = guesses.map(guess => guess);
	}

	let KEYBOARD_FIRST_LINE = ['Q', 'W', 'E', 'R', 'T', 'Y', 'U', 'I', 'O', 'P'];
	let KEYBOARD_SECOND_LINE = ['A', 'S', 'D', 'F', 'G', 'H', 'J', 'K', 'L'];
	let KEYBOARD_THIRD_LINE = ['Z', 'X', 'C', 'V', 'B', 'N', 'M'];

	for (let i = 0; i < KEYBOARD_FIRST_LINE.length; i++) {
		KEYBOARD_FIRST_LINE[i] = { letter: KEYBOARD_FIRST_LINE[i], state: 'notUsed', disabled: false };
	}
	for (let i = 0; i < KEYBOARD_SECOND_LINE.length; i++) {
		KEYBOARD_SECOND_LINE[i] = { letter: KEYBOARD_SECOND_LINE[i], state: 'notUsed', disabled: false };
	}
	for (let i = 0; i < KEYBOARD_THIRD_LINE.length; i++) {
		KEYBOARD_THIRD_LINE[i] = { letter: KEYBOARD_THIRD_LINE[i], state: 'notUsed', disabled: false };
	}

	let currentWordGuess = 0;
	let currentLetterGuess = 0;
	function keyboardEnter(input) {
		if (currentWordGuess >= TOTAL_TRIES) {
			return;
		}

		if (input === 'ENTER') {
			handleEnter();
			return;
		}

		if (input === 'DELETE') {
			if (currentLetterGuess > 0) {
				currentLetterGuess -= 1;
				guesses[currentWordGuess][currentLetterGuess].letter = ''
			}

			return;
		}

		if (currentLetterGuess < TOTAL_LETTERS) {
			guesses[currentWordGuess][currentLetterGuess].letter = input;
			currentLetterGuess++;
		}
	}

	async function doesWordExist(word) {
		return await axios.post('/api/words/valid', { word: word }).then(result => {
			console.log(result.data);
			return result.data.isValid;
		});
	}

	async function handleEnter() {
		let wordGuessed = guesses[currentWordGuess].map(word => word.letter).join('').toLowerCase();

		if (wordGuessed.length !== TOTAL_LETTERS) {
			alert('Word too short');
			return;
		}

		if (!await doesWordExist(wordGuessed)) {
			alert('Word is not in our list');
			return;
		}

		let wordToGuessParts = wordToGuess.split('');

		let correctLetter = 0;

		guesses[currentWordGuess].forEach((letterGuessedObject, letterGuessedIndex) => {
			let letterGuessed = letterGuessedObject.letter.toLowerCase();
			let setState = 'incorrect';
			let setKeyboardState = 'eliminated';

			if (wordToGuessParts[letterGuessedIndex] === letterGuessed) {
				correctLetter++;

				setState = 'correct';

				setKeyboardState = 'inWordCorrectSpot';
			} else if (wordToGuessParts.includes(letterGuessed)) {
				setState = 'correctWrongSpot';

				setKeyboardState = 'inWord';
			}

			guesses[currentWordGuess][letterGuessedIndex].state = setState;

			changeKeyboardLetterState(letterGuessed, setKeyboardState, (setKeyboardState === 'eliminated'));
		});

		if (correctLetter === TOTAL_LETTERS) {
			alert('YOU WIN!');
		}

		currentWordGuess++;
		currentLetterGuess = 0;
	}

	function changeKeyboardLetterState(letter, state, disabled = false) {
		KEYBOARD_FIRST_LINE = KEYBOARD_FIRST_LINE.map(keyboardObject => {
			if (keyboardObject.letter.toLowerCase() === letter) {
				keyboardObject.state = state;
				keyboardObject.disabled = disabled;
			}

			return keyboardObject;
		});

		KEYBOARD_SECOND_LINE = KEYBOARD_SECOND_LINE.map(keyboardObject => {
			if (keyboardObject.letter.toLowerCase() === letter) {
				keyboardObject.state = state;
				keyboardObject.disabled = disabled;
			}

			return keyboardObject;
		});

		KEYBOARD_THIRD_LINE = KEYBOARD_THIRD_LINE.map(keyboardObject => {
			if (keyboardObject.letter.toLowerCase() === letter) {
				keyboardObject.state = state;
				keyboardObject.disabled = disabled;
			}

			return keyboardObject;
		});
	}
</script>

<main>
	<h1>Words4Kids</h1>

	<div style="width: 100%">
		<table style="margin:auto">
		{#each guesses as guessedWord, i}
			<tr>
			{#each guessedWord as guessedLetter, j}
				<td style="border: 1px solid black; width: 40px; height: 60px;" class="{guessedLetter.state}">{guessedLetter.letter}</td>
			{/each}
			</tr>
		{/each}
		</table>

		<div style="padding-top:1em;">
			{#each KEYBOARD_FIRST_LINE as line}
				<button disabled={line.disabled} class="keyboardLetter {line.state}" on:click={() => keyboardEnter(line.letter)}>{line.letter}</button>
			{/each}
		</div>
		<div>
			{#each KEYBOARD_SECOND_LINE as line}
				<button disabled={line.disabled} class="keyboardLetter {line.state}" on:click={() => keyboardEnter(line.letter)}>{line.letter}</button>
			{/each}
		</div>
		<div>
			<button on:click={() => keyboardEnter('ENTER')}>ENTER</button>
			{#each KEYBOARD_THIRD_LINE as line}
				<button disabled={line.disabled} class="keyboardLetter {line.state}" on:click={() => keyboardEnter(line.letter)}>{line.letter}</button>
			{/each}
			<button on:click={() => keyboardEnter('DELETE')}>DELETE</button>
		</div>
	</div>
</main>

<style>
	main {
		text-align: center;
		max-width: 240px;
		margin: 0 auto;
	}

	h1 {
		color: #ff3e00;
		text-transform: uppercase;
		font-size: 2em;
		font-weight: 100;
	}

	@media (min-width: 640px) {
		main {
			max-width: none;
		}
	}

	.incorrect {
		background-color: lightgray;
	}
	.correct {
		background-color: green;
	}
	.correctWrongSpot {
		background-color: yellow;
	}

	.notUsed {
		background-color: lightgray;
	}
	.eliminated {
		background-color: darkgray;
	}
	.inWordCorrectSpot {
		background-color: green;
	}
	.inWord {
		background-color: yellow;
	}

	.keyboardLetter {
		width: 40px;
	}
</style>
