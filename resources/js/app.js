/**
 * Formulaire de demande de rendez-vous : aide à la saisie côté navigateur.
 *
 * Ces contrôles évitent un aller-retour au serveur pour les erreurs évidentes.
 * Ils ne remplacent pas la validation serveur (StoreAppointmentRequest),
 * qui reste la seule à faire foi : un visiteur peut désactiver JavaScript.
 */

// Mêmes règles que côté serveur.
const PHONE_PATTERN = /^(?:(?:\+|00)33|0)\s?[1-9](?:[\s.-]?\d{2}){4}$/;
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

const rules = {
    prospect_name: (value) => (value.trim().length >= 2 ? '' : 'Votre nom doit contenir au moins 2 caractères.'),
    prospect_email: (value) => (EMAIL_PATTERN.test(value.trim()) ? '' : 'Cette adresse e-mail n’est pas valide.'),
    prospect_phone: (value) => (PHONE_PATTERN.test(value.trim()) ? '' : 'Saisissez un numéro français valide, par exemple 06 12 34 56 78.'),
    preferred_at: (value) => (value === '' || new Date(value) > new Date() ? '' : 'Choisissez une date à venir.'),
    message: (value) => (value.trim().length >= 10 ? '' : 'Votre message doit contenir au moins 10 caractères.'),
};

/**
 * Affiche (ou efface) le message d’erreur d’un champ et renvoie true s’il est valide.
 */
function checkField(form, field) {
    const error = rules[field.name]?.(field.value) ?? '';
    const holder = form.querySelector(`[data-error-for="${field.name}"]`);

    if (holder) {
        holder.textContent = error;
    }

    field.classList.toggle('field-invalid', error !== '');
    field.toggleAttribute('aria-invalid', error !== '');

    return error === '';
}

const form = document.querySelector('[data-appointment-form]');

if (form) {
    const fields = [...form.elements].filter((element) => element.name in rules);

    // Vérification à la sortie de chaque champ.
    fields.forEach((field) => field.addEventListener('blur', () => checkField(form, field)));

    // À l’envoi : on bloque si une erreur est visible et on place le curseur sur le premier champ fautif.
    form.addEventListener('submit', (event) => {
        const invalid = fields.filter((field) => !checkField(form, field));

        if (invalid.length > 0) {
            event.preventDefault();
            invalid[0].focus();
        }
    });

    // Compteur de caractères du message (limite serveur : 1 000).
    const message = form.querySelector('#message');
    const counter = form.querySelector('[data-char-count]');

    if (message && counter) {
        const update = () => {
            counter.textContent = `${message.value.length} / ${message.maxLength}`;
        };

        message.addEventListener('input', update);
        update();
    }
}
