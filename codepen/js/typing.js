document.addEventListener("DOMContentLoaded", function () {
    const textJs = document.querySelector(".text-js");
    if (!textJs) return;

    const line1El = textJs.querySelector(".line-1");
    const line2El = textJs.querySelector(".line-2");

    if (!line1El || !line2El) return;

    // The sets of texts to type
    const textSets = [
        [line1El.innerText.trim(), line2El.innerText.trim()],
        ["Maximum revenue.", "Minimal hassle."],
        ["Seamless experience.", "Data-driven growth."]
    ];

    line1El.innerText = "";
    line2El.innerText = "";

    const cursor = document.createElement("span");
    cursor.innerText = "|";
    cursor.style.fontWeight = "400";
    cursor.style.color = "var(--accent)";
    cursor.style.animation = "blink 1s step-end infinite";

    let currentSetIndex = 0;
    const typingSpeed = 70; // ms per character
    const deletingSpeed = 40; // ms per character when deleting
    const pauseBetweenSets = 3000; // 3 seconds pause as requested
    const pauseBetweenLines = 500; // pause between line 1 and line 2

    function startSet() {
        line1El.innerText = "";
        line2El.innerText = "";
        
        let text1 = textSets[currentSetIndex][0];
        let text2 = textSets[currentSetIndex][1];
        
        let i = 0;
        let j = 0;

        function typeLine1() {
            if (i < text1.length) {
                line1El.innerText = text1.substring(0, i + 1);
                line1El.appendChild(cursor);
                i++;
                setTimeout(typeLine1, typingSpeed);
            } else {
                setTimeout(typeLine2, pauseBetweenLines);
            }
        }

        function typeLine2() {
            if (j < text2.length) {
                line2El.innerText = text2.substring(0, j + 1);
                line2El.appendChild(cursor);
                j++;
                setTimeout(typeLine2, typingSpeed);
            } else {
                // Done typing both lines. Pause for 3 seconds, then delete.
                setTimeout(deleteBothLines, pauseBetweenSets);
            }
        }

        function deleteBothLines() {
            if (j > 0) {
                j--;
                line2El.innerText = text2.substring(0, j);
                line2El.appendChild(cursor);
                setTimeout(deleteBothLines, deletingSpeed);
            } else if (i > 0) {
                i--;
                line1El.innerText = text1.substring(0, i);
                line1El.appendChild(cursor);
                setTimeout(deleteBothLines, deletingSpeed);
            } else {
                // Done deleting. Move to next set.
                currentSetIndex = (currentSetIndex + 1) % textSets.length;
                setTimeout(startSet, 500); // small pause before typing next set
            }
        }

        line1El.appendChild(cursor);
        typeLine1();
    }

    // Start typing after a short delay
    setTimeout(startSet, 1000);
});
