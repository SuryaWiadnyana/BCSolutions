document.addEventListener("DOMContentLoaded", function () {
    const textJs = document.querySelector(".text-js");
    if (!textJs) return;

    // Get the two lines
    const line1El = textJs.querySelector(".line-1");
    const line2El = textJs.querySelector(".line-2");

    if (!line1El || !line2El) return;

    // Save text and clear it
    const text1 = line1El.innerText;
    const text2 = line2El.innerText;

    line1El.innerText = "";
    line2El.innerText = "";

    // Create a blinking cursor element
    const cursor = document.createElement("span");
    cursor.innerText = "|";
    cursor.style.fontWeight = "400";
    cursor.style.color = "var(--accent)";
    cursor.style.animation = "blink 1s step-end infinite";
    
    // Put cursor at the start of line 1 initially
    line1El.appendChild(cursor);

    let i = 0;
    let j = 0;
    const typingSpeed = 70; // ms per character

    // Start typing after a short delay
    setTimeout(() => {
        function typeLine1() {
            if (i < text1.length) {
                // Update text and append cursor at the end of this line
                line1El.innerText = text1.substring(0, i + 1);
                line1El.appendChild(cursor);
                i++;
                setTimeout(typeLine1, typingSpeed);
            } else {
                // Pause before starting the second line
                setTimeout(typeLine2, 500);
            }
        }

        function typeLine2() {
            if (j < text2.length) {
                // Update text and move cursor to the end of the second line
                line2El.innerText = text2.substring(0, j + 1);
                line2El.appendChild(cursor);
                j++;
                setTimeout(typeLine2, typingSpeed);
            }
        }

        typeLine1();
    }, 1000);
});
