// Liste, création, modification et suppression des catégories (includes/category-setup.php)
(() => {
    const root = document.getElementById("category-setup");
    if (!root) {
        return;
    }

    const organisationId = root.dataset.organisationId;
    const list = root.querySelector("[data-role='list']");
    const empty = root.querySelector("[data-role='empty']");
    const form = root.querySelector("[data-role='form']");
    const parentSelect = form.elements["parent_id"];
    const fieldsContainer = root.querySelector("[data-role='fields']");
    const addFieldButton = root.querySelector("[data-role='add-field']");
    const message = root.querySelector("[data-role='message']");
    const listMessage = root.querySelector("[data-role='list-message']");
    const MAX_FIELDS = 20;

    const modalElement = document.getElementById("edit-category-modal");
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    // Liste affichée dans un modal (includes/modals/category-setup-modal.php) : Bootstrap n'empile pas les modals,
    // le modal de modification est sorti du modal parent, qui est fermé pendant la modification puis rouvert
    const parentModalElement = root.closest(".modal");
    // Boutons du formulaire de création : dans le pied du modal parent, ou sous le formulaire sur une page normale
    const actions = parentModalElement ?? root;
    const submitButton = actions.querySelector("[data-role='submit']");
    const submitNextButton = root.querySelector("[data-role='submit-next']"); // modal seulement (null sinon)
    const cancelButton = actions.querySelector("[data-role='cancel']");
    const doneButton = actions.querySelector("[data-role='done']"); // « Terminer » : modal seulement (null sinon)
    if (parentModalElement) {
        document.body.appendChild(modalElement);
        modalElement.addEventListener("hidden.bs.modal", () => {
            delete parentModalElement.dataset.editing;
            bootstrap.Modal.getOrCreateInstance(parentModalElement).show();
        });
    }
    const editForm = modalElement.querySelector("[data-role='edit-form']");
    const editParentSelect = editForm.elements["parent_id"];
    const editFieldsContainer = modalElement.querySelector("[data-role='edit-fields']");
    const editAddFieldButton = modalElement.querySelector("[data-role='edit-add-field']");
    const editMessage = modalElement.querySelector("[data-role='edit-message']");
    const editSubmitButton = modalElement.querySelector("[data-role='edit-submit']");
    const deleteButton = modalElement.querySelector("[data-role='delete']");
    const deleteConfirm = modalElement.querySelector("[data-role='delete-confirm']");
    const deleteConfirmButton = modalElement.querySelector("[data-role='delete-confirm-button']");

    let categories = [];
    let editedCategory = null;
    let fieldCounter = 0; // clé unique des lignes de champ ajoutées : fields[0], fields[1]…

    function showMessage(type, text, container = message) {
        container.innerHTML = "";
        if (!text) {
            return;
        }
        const alert = document.createElement("div");
        alert.className = `alert alert-${type} py-2`;
        alert.textContent = text;
        container.appendChild(alert);
    }

    // Formulaire de création commencé : « Annuler » et « Enregistrer » remplacent « Terminer » dans le modal,
    // pour ne pas quitter en croyant que la catégorie est enregistrée
    function updateActions() {
        const started = form.elements["name"].value.trim() !== "" || parentSelect.value !== "" || fieldsContainer.children.length > 0;
        cancelButton.hidden = !started;
        if (doneButton) {
            doneButton.hidden = started;
            submitButton.hidden = !started;
            submitNextButton.hidden = !started;
        }
    }

    function resetForm() {
        form.reset();
        form.classList.remove("was-validated");
        fieldsContainer.innerHTML = "";
        addFieldButton.hidden = false;
        showMessage("", "");
        updateActions();
    }

    // Ferme le modal, puis vide le formulaire une fois le modal caché (les boutons ne changent pas pendant l'animation)
    function closeParentModal() {
        parentModalElement.addEventListener("hidden.bs.modal", resetForm, { once: true });
        bootstrap.Modal.getOrCreateInstance(parentModalElement).hide();
    }

    async function fetchJson(url, options = {}) {
        try {
            const response = await fetch(url, options);
            return await response.json();
        } catch {
            return { success: false, message: "Impossible de contacter le serveur. Votre session a peut-être expiré." };
        }
    }

    // « Parent › Enfant » pour les sous-catégories
    function fullName(category, categories) {
        const parent = categories.find((c) => c.id === category.parent_id);
        return parent ? `${parent.name} › ${category.name}` : category.name;
    }

    // IDs des sous-catégories (directes ou non) : elles ne peuvent pas devenir parentes de la catégorie
    function descendantIds(categoryId) {
        const ids = [];
        const toVisit = [categoryId];
        while (toVisit.length) {
            const id = toVisit.pop();
            categories.filter((c) => c.parent_id === id && !ids.includes(c.id)).forEach((c) => {
                ids.push(c.id);
                toVisit.push(c.id);
            });
        }
        return ids;
    }

    function render() {
        list.innerHTML = "";
        empty.hidden = categories.length > 0;
        list.hidden = categories.length === 0;

        const selectedParent = parentSelect.value;
        parentSelect.length = 1; // garde l'option « Aucune »

        categories.forEach((category) => {
            const item = document.createElement("li");
            item.className = "list-group-item";
            const header = document.createElement("div");
            header.className = "d-flex justify-content-between align-items-center gap-2";

            // Nom cliquable : le crayon apparaît au survol
            const title = document.createElement("button");
            title.type = "button";
            title.className = "category-setup-edit btn btn-link p-0 fw-bold text-reset text-decoration-none text-start";
            title.setAttribute("aria-label", `Modifier la catégorie ${fullName(category, categories)}`);
            title.textContent = fullName(category, categories);
            title.insertAdjacentHTML("beforeend", '<svg class="category-setup-edit-icon ms-2" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/></svg>');
            title.addEventListener("click", () => openEditModal(category));

            const remove = document.createElement("button");
            remove.type = "button";
            remove.className = "btn btn-sm btn-outline-danger flex-shrink-0";
            remove.setAttribute("aria-label", `Supprimer la catégorie ${fullName(category, categories)}`);
            remove.textContent = "×";
            remove.addEventListener("click", () => askDelete(item, remove, category));

            header.append(title, remove);
            item.appendChild(header);

            if (category.fields.length) {
                const fields = document.createElement("div");
                fields.className = "d-flex flex-wrap gap-1 mt-1";
                category.fields.forEach((field) => {
                    const badge = document.createElement("span");
                    badge.className = "badge text-bg-light border fw-normal";
                    badge.textContent = field.name;
                    if (field.default) {
                        // « Taille · M » : la valeur par défaut en gris après le nom
                        const value = document.createElement("span");
                        value.className = "text-muted";
                        value.textContent = ` · ${field.default}`;
                        badge.appendChild(value);
                    }
                    fields.appendChild(badge);
                });
                item.appendChild(fields);
            }

            list.appendChild(item);
            parentSelect.add(new Option(fullName(category, categories), category.id));
        });

        parentSelect.value = selectedParent;
        // Catégorie parente choisie supprimée entre-temps : retour à « Aucune »
        if (parentSelect.selectedIndex === -1) {
            parentSelect.value = "";
        }
        updateActions();
    }

    // Confirmation affichée dans la ligne de la catégorie, sous son nom
    function askDelete(item, removeButton, category) {
        showMessage("", "", listMessage);
        removeButton.hidden = true;

        const confirm = document.createElement("div");
        confirm.className = "alert alert-danger mt-2 mb-0 py-2";
        const text = document.createElement("p");
        text.className = "mb-2";
        text.textContent = `Supprimer définitivement la catégorie « ${category.name} » et ses champs personnalisés ?`;
        const buttons = document.createElement("div");
        buttons.className = "d-flex gap-2 justify-content-end";
        const cancel = document.createElement("button");
        cancel.type = "button";
        cancel.className = "btn btn-sm btn-outline-secondary";
        cancel.textContent = "Annuler";
        const accept = document.createElement("button");
        accept.type = "button";
        accept.className = "btn btn-sm btn-danger";
        accept.textContent = "Supprimer";
        buttons.append(cancel, accept);
        confirm.append(text, buttons);
        item.appendChild(confirm);
        accept.focus();

        const close = () => {
            confirm.remove();
            removeButton.hidden = false;
            removeButton.focus();
        };
        cancel.addEventListener("click", close);
        accept.addEventListener("click", async () => {
            accept.disabled = true;
            const data = await deleteCategory(category);
            if (!data.success) {
                // Ex. catégorie encore utilisée par des objets
                close();
                showMessage("danger", data.message || "Erreur lors de la suppression de la catégorie.", listMessage);
                listMessage.scrollIntoView({ block: "nearest" });
                return;
            }
            showMessage("success", `Catégorie « ${category.name} » supprimée.`, listMessage);
            await refreshAfterChange();
        });
    }

    function deleteCategory(category) {
        const formData = new FormData();
        formData.append("organisation_id", organisationId);
        formData.append("category_id", category.id);
        return fetchJson("/api/category/delete-category.php", { method: "POST", body: formData });
    }

    async function loadCategories() {
        const data = await fetchJson(`/api/category/get-categories.php?organisation_id=${encodeURIComponent(organisationId)}`);
        if (!data.success) {
            showMessage("danger", data.message || "Impossible de charger les catégories.", listMessage);
            return null;
        }
        categories = data.categories;
        render();
        return categories;
    }

    function textInput(name, value, maxLength, label) {
        const input = document.createElement("input");
        input.type = "text";
        input.className = "form-control";
        input.name = name;
        input.value = value ?? "";
        input.maxLength = maxLength;
        input.placeholder = label;
        input.setAttribute("aria-label", label);
        return input;
    }

    // Ajoute une ligne de champ personnalisé dans container (formulaire de création ou modal) :
    // nom + valeur par défaut (optionnelle). key : préfixe des noms envoyés, ex. « fields[12] » →
    // fields[12][name] et fields[12][default] ; PHP les reçoit comme $_POST['fields'][12]['name'] / ['default'].
    // Mobile : nom sur toute la largeur, valeur par défaut et × en dessous ; à partir de sm : sur une ligne.
    function addField(container, addButton, key, field = {}, focus = true) {
        if (container.children.length >= MAX_FIELDS) {
            return;
        }

        const index = container.children.length + 1;
        const row = document.createElement("div");
        row.className = "row g-1 align-items-center";

        const nameCol = document.createElement("div");
        nameCol.className = "col-12 col-sm-6";
        const nameInput = textInput(`${key}[name]`, field.name, 45, `Nom du champ ${index}`);
        nameCol.appendChild(nameInput);

        // Préfixe « Défaut » (input-group-text) : on comprend ce qu'est la valeur même quand la case est remplie
        const defaultCol = document.createElement("div");
        defaultCol.className = "col";
        const defaultGroup = document.createElement("div");
        defaultGroup.className = "input-group";
        const defaultPrefix = document.createElement("span");
        defaultPrefix.className = "input-group-text";
        defaultPrefix.textContent = "Défaut";
        defaultGroup.append(defaultPrefix, textInput(`${key}[default]`, field.default, 200, `Valeur par défaut du champ ${index} (optionnel)`));
        defaultGroup.querySelector("input").placeholder = "optionnel";
        defaultCol.appendChild(defaultGroup);

        const removeCol = document.createElement("div");
        removeCol.className = "col-auto";
        const remove = document.createElement("button");
        remove.type = "button";
        remove.className = "btn btn-outline-danger";
        remove.setAttribute("aria-label", `Supprimer le champ ${index}`);
        remove.textContent = "×";
        remove.addEventListener("click", () => {
            row.remove();
            addButton.hidden = false;
            updateActions();
        });
        removeCol.appendChild(remove);

        row.append(nameCol, defaultCol, removeCol);
        container.appendChild(row);
        addButton.hidden = container.children.length >= MAX_FIELDS;
        updateActions();
        if (focus) {
            nameInput.focus();
        }
    }

    function openEditModal(category) {
        editedCategory = category;
        editForm.reset();
        editForm.classList.remove("was-validated");
        showMessage("", "", editMessage);
        deleteConfirm.hidden = true;
        deleteButton.hidden = false;

        editForm.elements["name"].value = category.name;

        // Parentes possibles : toutes sauf la catégorie elle-même et ses sous-catégories
        const excluded = [category.id, ...descendantIds(category.id)];
        editParentSelect.length = 1; // garde l'option « Aucune »
        categories.filter((c) => !excluded.includes(c.id)).forEach((c) => {
            editParentSelect.add(new Option(fullName(c, categories), c.id));
        });
        editParentSelect.value = category.parent_id ?? "";

        editFieldsContainer.innerHTML = "";
        editAddFieldButton.hidden = false;
        // Champs existants : clé = ID du champ (le serveur sait ainsi lequel est modifié)
        category.fields.forEach((field) => addField(editFieldsContainer, editAddFieldButton, `fields[${field.id}]`, field, false));

        if (parentModalElement) {
            // data-editing : le modal parent se ferme seulement le temps de la modification
            parentModalElement.dataset.editing = "1";
            parentModalElement.addEventListener("hidden.bs.modal", () => modal.show(), { once: true });
            bootstrap.Modal.getOrCreateInstance(parentModalElement).hide();
        } else {
            modal.show();
        }
    }

    async function refreshAfterChange() {
        const updated = await loadCategories();
        if (updated) {
            document.dispatchEvent(new CustomEvent("categories-changed", { detail: { categories: updated } }));
        }
    }

    // Vrai si la catégorie est enregistrée avec « + Ajouter une catégorie » : le modal reste ouvert
    let addAnother = false;
    submitNextButton?.addEventListener("click", () => {
        addAnother = true;
        form.requestSubmit(); // comme un clic sur « Enregistrer » : déclenche l'événement « submit » ci-dessous
    });

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const keepOpen = addAnother || !parentModalElement;
        addAnother = false;
        form.classList.add("was-validated");
        if (!form.checkValidity()) {
            form.elements["name"].focus(); // seul champ obligatoire, peut-être hors de l'écran
            return;
        }

        const formData = new FormData(form);
        formData.append("organisation_id", organisationId);

        submitButton.disabled = true;
        if (submitNextButton) {
            submitNextButton.disabled = true;
        }
        const data = await fetchJson("/api/category/create-category.php", { method: "POST", body: formData });
        submitButton.disabled = false;
        if (submitNextButton) {
            submitNextButton.disabled = false;
        }

        if (!data.success) {
            showMessage("danger", data.message || "Erreur lors de la création de la catégorie.");
            message.scrollIntoView({ block: "nearest" });
            return;
        }

        if (!keepOpen) {
            closeParentModal();
            await refreshAfterChange();
            return;
        }

        resetForm();
        showMessage("success", `Catégorie « ${formData.get("name")} » créée.`, listMessage);
        await refreshAfterChange();
        form.elements["name"].focus({ preventScroll: true }); // prêt pour la catégorie suivante
        // Le formulaire est long sur mobile : on remonte vers la liste, où la catégorie vient d'apparaître
        listMessage.scrollIntoView({ block: "center" });
    });

    // Dans le modal : ferme sans enregistrer ; sur une page normale : vide le formulaire
    cancelButton.addEventListener("click", () => (parentModalElement ? closeParentModal() : resetForm()));
    // « input » est aussi émis par la liste déroulante des catégories parentes
    form.addEventListener("input", () => {
        showMessage("", "", listMessage);
        updateActions();
    });

    editForm.addEventListener("submit", async (e) => {
        e.preventDefault();
        editForm.classList.add("was-validated");
        if (!editForm.checkValidity()) {
            return;
        }

        const formData = new FormData(editForm);
        formData.append("organisation_id", organisationId);
        formData.append("category_id", editedCategory.id);

        editSubmitButton.disabled = true;
        const data = await fetchJson("/api/category/update-category.php", { method: "POST", body: formData });
        editSubmitButton.disabled = false;

        if (!data.success) {
            showMessage("danger", data.message || "Erreur lors de la modification de la catégorie.", editMessage);
            return;
        }

        modal.hide();
        showMessage("success", `Catégorie « ${formData.get("name")} » modifiée.`, listMessage);
        await refreshAfterChange();
    });

    // Suppression en deux temps : « Supprimer » affiche la confirmation dans le modal
    deleteButton.addEventListener("click", () => {
        showMessage("", "", editMessage);
        modalElement.querySelector("[data-role='delete-name']").textContent = editedCategory.name;
        deleteConfirm.hidden = false;
        deleteButton.hidden = true;
        deleteConfirmButton.focus();
    });

    modalElement.querySelector("[data-role='delete-cancel']").addEventListener("click", () => {
        deleteConfirm.hidden = true;
        deleteButton.hidden = false;
    });

    deleteConfirmButton.addEventListener("click", async () => {
        deleteConfirmButton.disabled = true;
        const data = await deleteCategory(editedCategory);
        deleteConfirmButton.disabled = false;

        if (!data.success) {
            deleteConfirm.hidden = true;
            deleteButton.hidden = false;
            showMessage("danger", data.message || "Erreur lors de la suppression de la catégorie.", editMessage);
            return;
        }

        modal.hide();
        showMessage("success", `Catégorie « ${editedCategory.name} » supprimée.`, listMessage);
        await refreshAfterChange();
    });

    // fieldCounter++ : renvoie la valeur actuelle puis l'augmente de 1 (chaque nouvelle ligne a sa propre clé)
    addFieldButton.addEventListener("click", () => addField(fieldsContainer, addFieldButton, `fields[${fieldCounter++}]`));
    editAddFieldButton.addEventListener("click", () => addField(editFieldsContainer, editAddFieldButton, `new_fields[${fieldCounter++}]`));

    loadCategories();
})();
