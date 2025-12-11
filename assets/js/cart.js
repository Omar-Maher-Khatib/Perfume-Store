const counters = document.getElementsByClassName('counter');

// Loop through each counter and set up event listeners
Array.from(counters).forEach(counter => {
    const countElement = counter.querySelector('.count');
    const incrementButton = counter.querySelector('.increment');
    const decrementButton = counter.querySelector('.decrement');

    let count = parseInt(countElement.textContent); // Initialize counter value

    // Increment button event listener
    incrementButton.addEventListener('click', () => {
        count++;
        countElement.textContent = count; // Update the displayed count
    });

    // Decrement button event listener
    decrementButton.addEventListener('click', () => {
        if (count > 1) { // Prevent count from going below 1
            count--;
            countElement.textContent = count; // Update the displayed count
        }
    });
});