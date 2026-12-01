/*
    Dialogs (modals Bootstrap) qui demandent du texte : à l'ouverture, le champ marqué data-autofocus est sélectionné
    et, sur mobile, le clavier s'ouvre tout seul.
    Utilisation : ajouter l'attribut data-autofocus sur le champ, ex. <input type="text" … data-autofocus>
    Chargé sur toutes les pages par includes/head.php.
    La position du dialog en haut de l'écran sur mobile (place pour le clavier) est dans style.scss (« MODALS AVEC CLAVIER »).

    Pourquoi un champ invisible ?
    Sur iPhone, Safari n'ouvre le clavier que si le focus est donné pendant le clic de l'utilisateur. Or le dialog
    s'affiche avec une animation : quand il est visible (événement « shown.bs.modal »), le clic est déjà terminé et
    focus() sélectionne le champ… sans ouvrir le clavier. L'astuce :
    1. pendant le clic (événement « show.bs.modal », avant l'animation), on donne le focus à un champ invisible
       → le clavier s'ouvre ;
    2. quand le dialog est affiché, on déplace le focus vers le vrai champ → le clavier, déjà ouvert, reste ouvert.
*/
(() => {
    // Écran tactile (doigt) : (pointer: coarse) = pointeur imprécis. Sur ordinateur, pas besoin de l'astuce
    const isTouch = window.matchMedia("(pointer: coarse)").matches;
    let keyboardOpener = null;

    function openKeyboard() {
        keyboardOpener = document.createElement("input");
        keyboardOpener.type = "text";
        keyboardOpener.setAttribute("aria-hidden", "true");
        keyboardOpener.tabIndex = -1;
        // Invisible mais pas display: none (un élément caché ne peut pas recevoir le focus).
        // font-size 16px : en dessous, Safari zoome sur le champ qui reçoit le focus
        keyboardOpener.style.cssText = "position: fixed; top: 0; left: 0; width: 1px; height: 1px; opacity: 0; font-size: 16px; border: 0; padding: 0;";
        document.body.appendChild(keyboardOpener);
        // preventScroll : la page ne défile pas vers le champ invisible
        keyboardOpener.focus({ preventScroll: true });
    }

    function removeKeyboardOpener() {
        keyboardOpener?.remove();
        keyboardOpener = null;
    }

    // Les événements Bootstrap « remontent » (bubbling) jusqu'au document : un seul écouteur suffit pour tous les dialogs
    document.addEventListener("show.bs.modal", (e) => {
        if (isTouch && e.target.querySelector("[data-autofocus]")) {
            openKeyboard();
        }
    });

    document.addEventListener("shown.bs.modal", (e) => {
        const field = e.target.querySelector("[data-autofocus]");
        if (field) {
            field.focus();
            // Sélectionne le texte déjà écrit (ex. le nom actuel d'une catégorie) : taper le remplace directement
            field.select?.();
        }
        removeKeyboardOpener();
    });

    // Dialog fermé avant la fin de l'animation : on retire aussi le champ invisible
    document.addEventListener("hide.bs.modal", removeKeyboardOpener);
})();
