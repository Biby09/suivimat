// Fonctions sur les catégories partagées par scripts/article-setup.js, scripts/article-edit.js et
// scripts/category-setup.js : à charger AVANT eux.
// categories : liste de l'API (api/category/get-categories.php) : { id, name, parent_id, fields: [{ id, name, default }] }

// Catégorie et ses parentes, de la racine à la catégorie : [Grand-parent, Parent, Enfant]
window.categoryPath = (categoryId, categories) => {
    const path = [];
    let category = categories.find((c) => c.id === categoryId);
    // Garde-fou : une boucle dans les parentes (A parente de B, B parente de A) ne bloque pas la page
    while (category && !path.includes(category)) {
        path.unshift(category); // ajoute au début : la racine finit en premier
        const parentId = category.parent_id;
        category = categories.find((c) => c.id === parentId);
    }
    return path;
};

// Chemin complet en texte : « Stream deck › Accessoire › Support stream deck »
window.categoryLabel = (categoryId, categories) => window.categoryPath(categoryId, categories).map((c) => c.name).join(" › ");

// Copie de la liste triée par chemin complet : chaque sous-catégorie suit sa parente.
// localeCompare : tri alphabétique qui respecte les accents (« É » avec les « E »)
window.sortCategories = (categories) => [...categories].sort((a, b) =>
    window.categoryLabel(a.id, categories).localeCompare(window.categoryLabel(b.id, categories), "fr"));

// Champs personnalisés d'une catégorie, y compris ceux hérités de ses catégories parentes.
// Renvoie les champs de la racine à la catégorie (« Tentes » puis « Igloo ») ; un champ hérité porte
// inheritedFrom = nom de la catégorie parente qui le définit.
window.categoryFields = (categoryId, categories) => {
    const path = window.categoryPath(categoryId, categories);

    // flatMap : une liste de champs par catégorie, mises bout à bout en une seule liste
    return path.flatMap((c) => c.fields.map((field) => ({
        ...field,
        inheritedFrom: c.id === categoryId ? null : c.name,
    })));
};
