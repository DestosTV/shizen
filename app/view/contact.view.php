<!-- 
    ===================================================================
    PAGE DE CONTACT - FORMULAIRE ET INFOS CONTACT
    ===================================================================
    Page de contact complète avec :
    - Formulaire multi-section (infos perso, sondage, appréciation site)
    - Autocomplete localStorage pour nom/email/téléphone
    - Validation + messages d'erreur/succès
    - Barre latérale avec infos et réseaux sociaux
    =================================================================== 
-->

<!-- CONTENEUR PRINCIPAL -->
<div class="contact-container">
    <section class="contact-section">
        <h1 class="contact-title">Nous Contacter</h1>
        <p class="contact-subtitle">Avez-vous une question ? Nous serions heureux de vous aider !</p>

        <!-- LAYOUT : Formulaire + Barre infos côte à côte -->
        <div class="contact-content">
            <!-- FORMULAIRE DE CONTACT - Récolte données + sondage -->
            <form class="contact-form" id="contactForm" method="POST" action="?route=valcontact">
                <div class="form-requirements">
                    <h2>Formulaire de contact</h2>
                    <p>Les champs sont obligatoires sauf avis contraires</p>
                </div>

                <!-- SECTION INFOS PERSONNELLES -->
                <!-- Nom avec autocomplete localStorage -->
                <div class="form-group">
                    <label for="nom">Nom complet</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Entrez votre nom"
                        required
                        aria-label="Nom complet"
                        list="nomSuggestions" />
                    <datalist id="nomSuggestions"></datalist>
                </div>

                <!-- Email avec autocomplete localStorage -->
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="votre.email@exemple.com"
                        required
                        aria-label="Adresse email"
                        list="emailSuggestions" />
                    <datalist id="emailSuggestions"></datalist>
                </div>

                <!-- Téléphone avec autocomplete localStorage -->
                <div class="form-group">
                    <label for="telephone">Numéro de téléphone</label>
                    <input
                        type="tel"
                        id="telephone"
                        name="telephone"
                        placeholder="(418) XXX-XXXX"
                        aria-label="Numéro de téléphone"
                        list="telephoneSuggestions" />
                    <datalist id="telephoneSuggestions"></datalist>
                </div>

                <!-- SECTION SUJET ET TYPE -->
                <!-- Dropdown sujet de la demande -->
                <div class="form-group">
                    <label for="sujet">Sujet de votre demande</label>
                    <select id="sujet" name="sujet" required aria-label="Sujet de votre demande">
                        <option value="">-- Sélectionnez un sujet --</option>
                        <option value="temple">Question sur les temples</option>
                        <option value="blog">Question sur le blog</option>
                        <option value="boutique">Question sur la boutique</option>
                        <option value="compte">Problème de compte</option>
                        <option value="partenariat">Partenariat</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <!-- Radio : Type de demande (général/urgent/feedback) -->
                <fieldset class="form-group fieldset-group">
                    <legend>Type de demande</legend>
                    <div class="radio-group">
                        <div class="radio-item">
                            <input
                                type="radio"
                                id="general"
                                name="type_demande"
                                value="general"
                                required
                                aria-label="Demande générale" />
                            <label for="general">Demande générale</label>
                        </div>
                        <div class="radio-item">
                            <input
                                type="radio"
                                id="urgent"
                                name="type_demande"
                                value="urgent"
                                aria-label="Demande urgente" />
                            <label for="urgent">Demande urgente</label>
                        </div>
                        <div class="radio-item">
                            <input
                                type="radio"
                                id="feedback"
                                name="type_demande"
                                value="feedback"
                                aria-label="Retour/Feedback" />
                            <label for="feedback">Retour/Feedback </label>
                        </div>
                    </div>
                </fieldset>

                <!-- Textarea message -->
                <div class="form-group">
                    <label for="message">Votre message</label>
                    <textarea
                        id="message"
                        name="message"
                        placeholder="Décrivez votre message en détail..."
                        rows="6"
                        required
                        aria-label="Votre message"></textarea>
                </div>

                <!-- SECTION SONDAGE -->
                <!-- Rating : Appréciation du site (1-5) -->
                <fieldset class="form-group fieldset-group">
                    <legend>Comment appréciez-vous notre site ?</legend>
                    <div class="rating-group">
                        <div class="rating-item">
                            <input
                                type="radio"
                                id="rating1"
                                name="appreciation_site"
                                value="1"
                                aria-label="Très insatisfait" />
                            <label for="rating1">
                                <span class="rating-number">1</span>
                                <span class="rating-label">Très insatisfait</span>
                            </label>
                        </div>
                        <div class="rating-item">
                            <input
                                type="radio"
                                id="rating2"
                                name="appreciation_site"
                                value="2"
                                aria-label="Insatisfait" />
                            <label for="rating2">
                                <span class="rating-number">2</span>
                                <span class="rating-label">Insatisfait</span>
                            </label>
                        </div>
                        <div class="rating-item">
                            <input
                                type="radio"
                                id="rating3"
                                name="appreciation_site"
                                value="3"
                                aria-label="Neutre" />
                            <label for="rating3">
                                <span class="rating-number">3</span>
                                <span class="rating-label">Neutre</span>
                            </label>
                        </div>
                        <div class="rating-item">
                            <input
                                type="radio"
                                id="rating4"
                                name="appreciation_site"
                                value="4"
                                aria-label="Satisfait" />
                            <label for="rating4">
                                <span class="rating-number">4</span>
                                <span class="rating-label">Satisfait</span>
                            </label>
                        </div>
                        <div class="rating-item">
                            <input
                                type="radio"
                                id="rating5"
                                name="appreciation_site"
                                value="5"
                                aria-label="Très satisfait" />
                            <label for="rating5">
                                <span class="rating-number">5</span>
                                <span class="rating-label">Très satisfait</span>
                            </label>
                        </div>
                    </div>
                </fieldset>

                <!-- Sondage - Questions supplémentaires -->
                <fieldset class="form-group fieldset-group">
                    <legend>Sondage</legend>

                    <!-- Question 1 : Visite temple grâce à Shizen -->
                    <div class="survey-question">
                        <p class="survey-label">Avez-vous visité un temple grâce à Shizen ?</p>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input
                                    type="radio"
                                    id="survey1_yes"
                                    name="sondage_visite_temple"
                                    value="oui"
                                    aria-label="Oui, j'ai visité un temple" />
                                <label for="survey1_yes">Oui</label>
                            </div>
                            <div class="radio-item">
                                <input
                                    type="radio"
                                    id="survey1_no"
                                    name="sondage_visite_temple"
                                    value="non"
                                    aria-label="Non, je n'ai pas visité de temple" />
                                <label for="survey1_no">Non</label>
                            </div>
                            <div class="radio-item">
                                <input
                                    type="radio"
                                    id="survey1_maybe"
                                    name="sondage_visite_temple"
                                    value="peut-etre"
                                    aria-label="Peut-être à l'avenir" />
                                <label for="survey1_maybe">Peut-être à l'avenir</label>
                            </div>
                        </div>
                    </div>

                    <!-- Question 2 : Recommandation -->
                    <div class="survey-question">
                        <p class="survey-label">Recommanderiez-vous Shizen à un ami ?</p>
                        <div class="radio-group">
                            <div class="radio-item">
                                <input
                                    type="radio"
                                    id="survey2_yes"
                                    name="sondage_recommandation"
                                    value="oui"
                                    aria-label="Oui, je recommande Shizen" />
                                <label for="survey2_yes">Oui, je le recommande</label>
                            </div>
                            <div class="radio-item">
                                <input
                                    type="radio"
                                    id="survey2_maybe"
                                    name="sondage_recommandation"
                                    value="peut-etre"
                                    aria-label="Peut-être" />
                                <label for="survey2_maybe">Peut-être</label>
                            </div>
                            <div class="radio-item">
                                <input
                                    type="radio"
                                    id="survey2_no"
                                    name="sondage_recommandation"
                                    value="non"
                                    aria-label="Non" />
                                <label for="survey2_no">Non</label>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- SECTION CONDITIONS -->
                <!-- Checkbox conditions obligatoires -->
                <div class="form-group checkbox-group">
                    <div class="checkbox-item">
                        <input
                            type="checkbox"
                            id="conditions"
                            name="conditions"
                            value="1"
                            required
                            aria-label="J'accepte les conditions" />
                        <label for="conditions">J'accepte les conditions d'utilisation</label>
                    </div>
                </div>

                <!-- MESSAGES FEEDBACK - Affichage des erreurs/succès -->
                <?php if (!empty($_GET['error'])): ?>
                    <div class="message error-message">
                        <?php
                        $errors = [
                            'empty' => 'Veuillez remplir tous les champs obligatoires.',
                            'email_invalid' => 'Veuillez entrer une adresse email valide.',
                            'conditions' => 'Vous devez accepter les conditions d\'utilisation.',
                            'send_failed' => 'Une erreur s\'est produite lors de l\'envoi. Veuillez réessayer.'
                        ];
                        echo $errors[$_GET['error']] ?? 'Une erreur est survenue.';
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($_GET['success'])): ?>
                    <div class="message success-message">
                        Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.
                    </div>
                <?php endif; ?>

                <!-- BOUTONS - Submit et Reset -->
                <div class="form-buttons">
                    <button type="reset" class="reset-button" onclick="window.location.reload()">Effacer</button>
                    <button type="submit" class="submit-button">Envoyer le message</button>
                </div>
            </form>

            <!-- BARRE LATÉRALE - Infos et réseaux sociaux -->
            <aside class="contact-info">
                <h2>Informations de contact</h2>
                <!-- Email -->
                <div class="info-item">
                    <h3>Adresse email</h3>
                    <p><a href="mailto:contact@shizen.ca">contact@shizen.ca</a></p>
                </div>
                <!-- Téléphone -->
                <div class="info-item">
                    <h3>Téléphone</h3>
                    <p><a href="tel:+14183852845">(418) 385-2845</a></p>
                </div>
                <!-- Adresse avec lien géolocalisation -->
                <div class="info-item">
                    <h3>Adresse</h3>
                    <p><a href="#" class="address-link" data-address="2505+Rue+Saint-Hubert,+Jonqui%C3%A8re,+QC+G7X+5M5" data-lat="48.4331" data-lon="-71.2493">2505 Rue Saint-Hubert<br />Jonquière, QC G7X 5M5, Canada</a></p>
                </div>
                <!-- Horaires d'ouverture -->
                <div class="info-item">
                    <h3>Horaires</h3>
                    <p>Lundi - Vendredi : 9h - 18h<br />Samedi - Dimanche : Fermé</p>
                </div>
                <!-- Liens réseaux sociaux -->
                <div class="info-item info-social">
                    <h3>Nous suivre</h3>
                    <ul class="social-links">
                        <li><a href="https://www.facebook.com" aria-label="Facebook"><img src="public/img/picto/facebook.png" alt="Facebook" /></a></li>
                        <li><a href="https://www.instagram.com" aria-label="Instagram"><img src="public/img/picto/instagram.png" alt="Instagram" /></a></li>
                        <li><a href="https://www.tiktok.com" aria-label="TikTok"><img src="public/img/picto/tiktok.png" alt="TikTok" /></a></li>
                        <li><a href="https://www.messenger.com" aria-label="Messenger"><img src="public/img/picto/messenger.png" alt="Messenger" /></a></li>
                    </ul>
                </div>
            </aside>
        </div>
    </section>
</div>

<!-- SCRIPT - Gestion autocomplete et validation (localStorage) -->
<script src="public/js/contact.js"></script>