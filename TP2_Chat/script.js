const messagesContainer = document.getElementById("messages");
const messageForm = document.getElementById("message-form");
const messageInput = document.getElementById("message-input");
const statusElement = document.getElementById("status");

const currentUserId = messagesContainer.dataset.userId;

let chargement = false;

// Recuperer les messages
async function chargerMessages() {

    if (chargement) return;

    chargement = true;

    try {

        const response = await fetch(
            "recuperer_messages.php",
            { cache: "no-store" }
        );

        if (response.status === 401) {
            window.location.href = "connexion.php";
            return;
        }

        if (!response.ok) {
            throw new Error("Impossible de charger les messages.");
        }

        const messages = await response.json();

        const procheDuBas =
            messagesContainer.scrollHeight
            - messagesContainer.scrollTop
            - messagesContainer.clientHeight < 100;
        messagesContainer.innerHTML = "";

        messages.forEach(message => {

            const div = document.createElement("div");

            div.classList.add("message");

            // Identifier les messages de l'utilisateur connecte
            if (String(message.user_id) === currentUserId) {
                div.classList.add("own-message");
            } else {
                div.classList.add("other-message");
            }

            const username = document.createElement("strong");
            username.textContent = message.username;

            const contenu = document.createElement("p");
            contenu.textContent = message.message;

            const date = document.createElement("small");
            date.textContent = message.created_at;

            div.append(username, contenu, date);

            messagesContainer.appendChild(div);

        });
        if (procheDuBas) {
            messagesContainer.scrollTop =
                messagesContainer.scrollHeight;
        }

    } catch (error) {

        console.error(error);
        statusElement.textContent = error.message;

    } finally {

        chargement = false;

    }
}

// Envoyer un message
messageForm.addEventListener("submit", async function (event) {

    event.preventDefault();

    const bouton = messageForm.querySelector("button");

    bouton.disabled = true;

    const formData = new FormData(messageForm);

    try {

        const response = await fetch("envoyer_message.php", {

            method: "POST",

            body: formData

        });

        if (response.status === 401) {
            window.location.href = "connexion.php";
            return;
        }

        const resultat = await response.json();

        if (!response.ok || !resultat.success) {
            throw new Error(resultat.error || "Erreur d'envoi.");
        }

        messageInput.value = "";

        statusElement.textContent = "";

        chargerMessages();

    } catch (error) {

        statusElement.textContent = error.message;

    } finally {

        bouton.disabled = false;

    }

});

// Chargement initial
chargerMessages();

// Actualisation toutes les deux secondes
setInterval(chargerMessages, 2000);