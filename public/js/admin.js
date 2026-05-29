function switchToTempleEdit() {
    const detailDiv = document.getElementById('templeDetail');
    const editHTML = detailDiv.getAttribute('data-edit-html');
    detailDiv.innerHTML = editHTML;
    document.getElementById('templeModifyBtn').style.display = 'none';
    document.getElementById('templeDeleteBtn').style.display = 'none';
}

function cancelTempleEdit() {
    const templeId = document.getElementById('templeDetail').getAttribute('data-temple-id');
    showTempleDetail(templeId);
}

function switchToActualiteEdit() {
    const detailDiv = document.getElementById('actualiteDetail');
    const editHTML = detailDiv.getAttribute('data-edit-html');
    detailDiv.innerHTML = editHTML;
    document.getElementById('actualiteModifyBtn').style.display = 'none';
    document.getElementById('actualiteDeleteBtn').style.display = 'none';
}

function cancelActualiteEdit() {
    const actualiteId = document.getElementById('actualiteDetail').getAttribute('data-actualite-id');
    showActualiteDetail(actualiteId);
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

function escapeHtmlAttr(text) {
    return text.replace(/&/g, '&amp;')
               .replace(/</g, '&lt;')
               .replace(/>/g, '&gt;')
               .replace(/"/g, '&quot;')
               .replace(/'/g, '&#039;');
}

function showTempleDetail(templeId) {
    const templeModal = document.getElementById('templeModal');
    const listItem = document.querySelector(`.admin-list-item[data-id="${templeId}"]`);
    if (!listItem) {
        console.error('Temple non trouvé:', templeId);
        return;
    }
    
    const nom = listItem.getAttribute('data-nom');
    const ville = listItem.getAttribute('data-ville');
    const province = listItem.getAttribute('data-province') || '';
    const dateCreation = listItem.getAttribute('data-dateCreation') || '';
    const miniDescription = listItem.getAttribute('data-miniDescription');
    const description = listItem.getAttribute('data-description');
    const paragraphe1 = listItem.getAttribute('data-paragraphe1') || '';
    const paragraphe2 = listItem.getAttribute('data-paragraphe2') || '';
    const paragraphe3 = listItem.getAttribute('data-paragraphe3') || '';
    const paragraphe4 = listItem.getAttribute('data-paragraphe4') || '';
    const photo = listItem.getAttribute('data-photo') || '';
    const afficher = listItem.getAttribute('data-afficher');

    const viewHTML = `
        <h2>${escapeHtml(nom)}</h2>
        <div style="margin-top: 20px;">
            <p><strong>Ville :</strong> ${escapeHtml(ville)}</p>
            <p><strong>Province :</strong> ${province ? escapeHtml(province) : '<em style="color: #999;">Non spécifiée</em>'}</p>
            <p><strong>Année de construction :</strong> ${dateCreation ? escapeHtml(dateCreation) : '<em style="color: #999;">Non spécifiée</em>'}</p>
            <p><strong>Afficher :</strong> <span style="color: ${afficher == 1 ? '#28a745' : '#dc3545'}; font-weight: 600;">${afficher == 1 ? '✓ Oui' : '✕ Non'}</span></p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Mini Description :</strong></p>
            <p>${escapeHtml(miniDescription)}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Description :</strong></p>
            <p>${escapeHtml(description)}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 1 :</strong></p>
            <p>${paragraphe1 ? escapeHtml(paragraphe1) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 2 :</strong></p>
            <p>${paragraphe2 ? escapeHtml(paragraphe2) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 3 :</strong></p>
            <p>${paragraphe3 ? escapeHtml(paragraphe3) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 4 :</strong></p>
            <p>${paragraphe4 ? escapeHtml(paragraphe4) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
    `;

    const editHTML = `
        <h2>Modifier le temple</h2>
        <form method="POST" action="?route=admin" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="hidden" name="action" value="update_temple">
            <input type="hidden" name="id_temple" value="${templeId}">
            
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Nom</label>
                <input type="text" name="nom_temple" value="${escapeHtmlAttr(nom)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Ville</label>
                <input type="text" name="ville" value="${escapeHtmlAttr(ville)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Province</label>
                <input type="text" name="province" value="${escapeHtmlAttr(province)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Année de création</label>
                <input type="text" name="dateCreation" value="${escapeHtmlAttr(dateCreation)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Mini Description</label>
                <input type="text" name="miniDescription" value="${escapeHtmlAttr(miniDescription)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Description</label>
                <textarea name="description" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(description)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 1</label>
                <textarea name="paragraphe1" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe1)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 2</label>
                <textarea name="paragraphe2" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe2)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 3</label>
                <textarea name="paragraphe3" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe3)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 4</label>
                <textarea name="paragraphe4" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe4)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Photo (chemin)</label>
                <input type="text" name="photo" value="${escapeHtmlAttr(photo)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="afficher_temple" id="afficher_temple" ${afficher == 1 ? 'checked' : ''} style="width: 18px; height: 18px; cursor: pointer;">
                <label for="afficher_temple" style="font-weight: 600; font-family: 'Raleway', sans-serif; cursor: pointer; margin: 0;">Afficher</label>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="button" class="btn-delete" onclick="cancelTempleEdit()">Annuler</button>
                <button type="submit" class="btn-submit">Enregistrer</button>
            </div>
        </form>
    `;

    document.getElementById('templeDetail').innerHTML = viewHTML;
    document.getElementById('templeDetail').setAttribute('data-edit-html', editHTML);
    document.getElementById('templeDetail').setAttribute('data-temple-id', templeId);
    document.getElementById('modalTempleId').value = templeId;
    
    const templeModifyBtn = document.getElementById('templeModifyBtn');
    templeModifyBtn.style.display = 'block';
    
    templeModal.classList.add('active');
}

function showActualiteDetail(actualiteId) {
    const actualiteModal = document.getElementById('actualiteModal');
    const listItem = document.querySelector(`.admin-list-item[data-id="${actualiteId}"]`);
    if (!listItem) {
        console.error('Actualité non trouvée:', actualiteId);
        return;
    }
    
    const nom = listItem.getAttribute('data-nom');
    const dateParution = listItem.getAttribute('data-dateParution') || '';
    const miniDescription = listItem.getAttribute('data-miniDescription');
    const description = listItem.getAttribute('data-description');
    const paragraphe1 = listItem.getAttribute('data-paragraphe1') || '';
    const paragraphe2 = listItem.getAttribute('data-paragraphe2') || '';
    const paragraphe3 = listItem.getAttribute('data-paragraphe3') || '';
    const lien = listItem.getAttribute('data-lien') || '';
    const photo = listItem.getAttribute('data-photo') || '';
    const afficher = listItem.getAttribute('data-afficher');

    const viewHTML = `
        <h2>${escapeHtml(nom)}</h2>
        <div style="margin-top: 20px;">
            <p><strong>Date de parution :</strong> ${dateParution ? escapeHtml(dateParution) : '<em style="color: #999;">Non spécifiée</em>'}</p>
            <p><strong>Afficher :</strong> <span style="color: ${afficher == 1 ? '#28a745' : '#dc3545'}; font-weight: 600;">${afficher == 1 ? '✓ Oui' : '✕ Non'}</span></p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Mini Description :</strong></p>
            <p>${escapeHtml(miniDescription)}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Description :</strong></p>
            <p>${escapeHtml(description)}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 1 :</strong></p>
            <p>${paragraphe1 ? escapeHtml(paragraphe1) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 2 :</strong></p>
            <p>${paragraphe2 ? escapeHtml(paragraphe2) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Paragraphe 3 :</strong></p>
            <p>${paragraphe3 ? escapeHtml(paragraphe3) : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
        <div style="margin-top: 20px;">
            <p><strong>Lien :</strong></p>
            <p>${lien ? `<a href="${escapeHtml(lien)}" target="_blank" style="color: #4a90e2; text-decoration: underline;">${escapeHtml(lien)}</a>` : '<em style="color: #999;">Non spécifié</em>'}</p>
        </div>
    `;

    const editHTML = `
        <h2>Modifier l'actualité</h2>
        <form method="POST" action="?route=admin" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="hidden" name="action" value="update_actualite">
            <input type="hidden" name="id_actualite" value="${actualiteId}">
            
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Nom</label>
                <input type="text" name="nom_actualite" value="${escapeHtmlAttr(nom)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Date de parution</label>
                <input type="text" name="dateParution" value="${escapeHtmlAttr(dateParution)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Photo (chemin)</label>
                <input type="text" name="photo_actualite" value="${escapeHtmlAttr(photo)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Mini Description</label>
                <input type="text" name="miniDescription_actualite" value="${escapeHtmlAttr(miniDescription)}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Description</label>
                <textarea name="description_actualite" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(description)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 1</label>
                <textarea name="paragraphe1_actualite" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe1)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 2</label>
                <textarea name="paragraphe2_actualite" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe2)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Paragraphe 3</label>
                <textarea name="paragraphe3_actualite" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; min-height: 80px; font-family: 'Raleway', sans-serif;">${escapeHtml(paragraphe3)}</textarea>
            </div>

            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 5px; font-family: 'Raleway', sans-serif;">Lien</label>
                <input type="url" name="lien_actualite" value="${escapeHtmlAttr(lien)}" placeholder="https://" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: 'Raleway', sans-serif;">
            </div>

            <div style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="afficher_actualite" id="afficher_actualite" ${afficher == 1 ? 'checked' : ''} style="width: 18px; height: 18px; cursor: pointer;">
                <label for="afficher_actualite" style="font-weight: 600; font-family: 'Raleway', sans-serif; cursor: pointer; margin: 0;">Afficher</label>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="button" class="btn-delete" onclick="cancelActualiteEdit()">Annuler</button>
                <button type="submit" class="btn-submit">Enregistrer</button>
            </div>
        </form>
    `;

    document.getElementById('actualiteDetail').innerHTML = viewHTML;
    document.getElementById('actualiteDetail').setAttribute('data-edit-html', editHTML);
    document.getElementById('actualiteDetail').setAttribute('data-actualite-id', actualiteId);
    document.getElementById('modalActualiteId').value = actualiteId;
    
    const actualiteModifyBtn = document.getElementById('actualiteModifyBtn');
    actualiteModifyBtn.style.display = 'block';
    
    actualiteModal.classList.add('active');
}

document.addEventListener('DOMContentLoaded', function() {
    // Navigation entre sections
    const navButtons = document.querySelectorAll('.nav-btn');
    const sections = document.querySelectorAll('.admin-section');

    navButtons.forEach(button => {
        button.addEventListener('click', function() {
            const sectionId = this.getAttribute('data-section');
            navButtons.forEach(btn => btn.classList.remove('active'));
            sections.forEach(section => section.classList.remove('active'));
            this.classList.add('active');
            const section = document.getElementById(sectionId);
            if (section) {
                section.classList.add('active');
            }
        });
    });

    // Modal pour les détails
    const avisModal = document.getElementById('avisModal');
    const templeModal = document.getElementById('templeModal');
    const actualiteModal = document.getElementById('actualiteModal');
    
    // Fermer les modals avec le bouton close
    document.querySelectorAll('.modal-close').forEach(button => {
        button.addEventListener('click', function() {
            avisModal.classList.remove('active');
            templeModal.classList.remove('active');
            actualiteModal.classList.remove('active');
        });
    });

    // Fermer les modals en cliquant en dehors
    window.addEventListener('click', function(event) {
        if (event.target === avisModal) avisModal.classList.remove('active');
        if (event.target === templeModal) templeModal.classList.remove('active');
        if (event.target === actualiteModal) actualiteModal.classList.remove('active');
    });

    // Détails des avis
    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const avisId = this.getAttribute('data-id');
            showAvisDetail(avisId);
        });
    });

    // Détails des temples
    document.querySelectorAll('.btn-detail-temple').forEach(button => {
        button.addEventListener('click', function() {
            const templeId = this.getAttribute('data-id');
            showTempleDetail(templeId);
        });
    });

    // Détails des actualités
    document.querySelectorAll('.btn-detail-actualite').forEach(button => {
        button.addEventListener('click', function() {
            const actualiteId = this.getAttribute('data-id');
            showActualiteDetail(actualiteId);
        });
    });

    // Fonction pour afficher les détails des avis
    function showAvisDetail(avisId) {
        const card = document.querySelector(`[data-id="${avisId}"]`).closest('.avis-card');
        const titre = card.getAttribute('data-titre');
        const note = card.getAttribute('data-note');
        const contenu = card.getAttribute('data-contenu');

        const stars = '★'.repeat(note) + '☆'.repeat(5 - note);
        const detailHTML = `
            <h2>${escapeHtml(titre)}</h2>
            <div class="avis-meta">
                <span class="note-stars">${stars}</span>
                <span class="note-value">${note}/5</span>
            </div>
            <div class="avis-text">
                ${escapeHtml(contenu)}
            </div>
        `;

        document.getElementById('avisDetail').innerHTML = detailHTML;
        document.getElementById('modalAvisId').value = avisId;
        avisModal.classList.add('active');
    }
});
