document.addEventListener("DOMContentLoaded", () => {

    /* -----------------------------
       ELEMENT REFERENCES
    ----------------------------- */
    const welcomeSection = document.getElementById("welcomeSection");
    const responseSection = document.getElementById("responseSection");
    const promptInput = document.getElementById("promptInput");
    const sendBtn = document.getElementById("sendBtn");
    const generateForm = document.getElementById("generateForm");
    const charCounter = document.getElementById("charCounter");
    const quickActions = document.getElementById("quickActions");
    const inputContainer = document.getElementById("inputContainer");

    /* Loading Elements */
    const loadingOverlay = document.getElementById("loadingOverlay");
    const funMessage = document.getElementById("funMessage");
    const thinkingEmoji = document.getElementById("thinkingEmoji");

    /* Response Action Buttons */
    const copyBtn = document.getElementById("copyBtn");
    const speakBtn = document.getElementById("speakBtn");
    const downloadBtn = document.getElementById("downloadBtn");
    const regenerateBtn = document.getElementById("regenerateBtn");
    const likeBtn = document.getElementById("likeBtn");
    const dislikeBtn = document.getElementById("dislikeBtn");
    const responseText = document.getElementById("responseText");

    /* New chat button */
    const newChatBtn = document.getElementById("newChatBtn");


    /* Fun dynamic loading messages */
    const funMessages = [
        "Analyzing your request...",
        "Thinking deeply...",
        "Generating the best possible answer...",
        "Looking into the universe...",
        "Searching for intelligent response...",
        "Your wish is my command...",
        "Cooking something brilliant...",
        "Almost there..."
    ];


    /* -----------------------------
       AUTO EXPAND TEXTAREA
    ----------------------------- */
    promptInput.addEventListener("input", () => {
        promptInput.style.height = "auto";
        promptInput.style.height = promptInput.scrollHeight + "px";

        charCounter.textContent = `${promptInput.value.length} / 4,000`;

        if (promptInput.value.trim().length > 0) {
            quickActions.style.display = "none";
            inputContainer.style.borderRadius = "14px";
        } else {
            quickActions.style.display = "flex";
        }
    });


    /* -----------------------------
       QUICK ACTION BUTTONS
    ----------------------------- */
    document.querySelectorAll(".quick-action").forEach(btn => {
        btn.addEventListener("click", () => {
            promptInput.value = btn.dataset.prompt;
            promptInput.dispatchEvent(new Event("input"));
            promptInput.focus();
        });
    });

    document.querySelectorAll(".suggestion-card").forEach(card => {
        card.addEventListener("click", () => {
            promptInput.value = card.dataset.prompt + " ";
            promptInput.dispatchEvent(new Event("input"));
            promptInput.focus();
        });
    });


    /* -----------------------------
       FORM SUBMISSION
    ----------------------------- */
    generateForm.addEventListener("submit", () => {
        startLoadingAnimation();
    });


    /* -----------------------------
       LOADING ANIMATION
    ----------------------------- */
    function startLoadingAnimation() {
        loadingOverlay.style.display = "flex";

        let index = 0;

        const interval = setInterval(() => {
            funMessage.textContent = funMessages[index];
            thinkingEmoji.textContent = ["🤔", "🧠", "💭", "✨"][index % 4];
            index = (index + 1) % funMessages.length;
        }, 1500);

        setTimeout(() => clearInterval(interval), 30000); // stop eventually
    }


    /* -----------------------------
       COPY BUTTON
    ----------------------------- */
    if (copyBtn) {
        copyBtn.addEventListener("click", () => {
            navigator.clipboard.writeText(responseText.textContent);
            showToast("Copied to clipboard!");
        });
    }


    /* -----------------------------
       SPEAK BUTTON
    ----------------------------- */
    if (speakBtn) {
        speakBtn.addEventListener("click", () => {
            const utterance = new SpeechSynthesisUtterance(responseText.textContent);
            utterance.lang = "en-US";
            speechSynthesis.speak(utterance);
        });
    }


    /* -----------------------------
       DOWNLOAD BUTTON
    ----------------------------- */
    if (downloadBtn) {
        downloadBtn.addEventListener("click", () => {
            const blob = new Blob([responseText.textContent], { type: "text/plain" });
            const url = URL.createObjectURL(blob);

            const a = document.createElement("a");
            a.href = url;
            a.download = "ai-response.txt";
            a.click();

            URL.revokeObjectURL(url);
        });
    }


    /* -----------------------------
       LIKE / DISLIKE ACTIONS
    ----------------------------- */
    if (likeBtn && dislikeBtn) {
        likeBtn.addEventListener("click", () => {
            likeBtn.classList.add("active");
            dislikeBtn.classList.remove("active");
            showToast("Thanks for your feedback!");
        });

        dislikeBtn.addEventListener("click", () => {
            dislikeBtn.classList.add("active");
            likeBtn.classList.remove("active");
            showToast("We'll try to do better!");
        });
    }


    /* -----------------------------
       REGENERATE
    ----------------------------- */
    if (regenerateBtn) {
        regenerateBtn.addEventListener("click", () => {
            promptInput.value = promptInput.value || "Regenerate the previous answer.";
            generateForm.submit();
        });
    }


    /* -----------------------------
       NEW CHAT
    ----------------------------- */
    if (newChatBtn) {
        newChatBtn.addEventListener("click", () => {
            window.location.href = window.location.pathname;
        });
    }


    /* -----------------------------
       TOAST FUNCTION
    ----------------------------- */
    function showToast(message) {
        const container = document.getElementById("toastContainer");
        const toast = document.createElement("div");
        toast.classList.add("toast");
        toast.textContent = message;

        container.appendChild(toast);

        setTimeout(() => {
            toast.style.opacity = "0";
            setTimeout(() => toast.remove(), 300);
        }, 1800);
    }


    /* -----------------------------
       CTRL + ENTER TO SEND
    ----------------------------- */
    promptInput.addEventListener("keydown", (e) => {
        if (e.ctrlKey && e.key === "Enter") {
            generateForm.submit();
        }
    });

});
