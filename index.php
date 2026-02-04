<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Adhérents - Inscription</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .alert { padding: 15px; background-color: #2ecc71; color: white; border-radius: 4px; margin-bottom: 20px; text-align: center; display: none; font-weight: bold; }
        .hidden { display: none; }
        .price-info { color: #7f8c8d; font-size: 0.85em; margin-top: 5px; display: block; }
        input:required, select:required { border-left: 3px solid #e74c3c; }
        .payment-detail { background: #f1f8ff; padding: 15px; border-left: 4px solid #3498db; margin-top: 10px; border-radius: 4px; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; margin-top: 10px; cursor: pointer; }
        .checkbox-group input { width: auto; margin: 0; }
        .nav-links { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 10px; }
        hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }

        /* Styles pour l'auto-complétion */
        .search-container { background: #ebf5fb; padding: 15px; border-radius: 8px; margin-bottom: 25px; border: 2px dashed #3498db; position: relative; }
        #search-results { position: absolute; background: white; border: 1px solid #ccc; width: 100%; max-width: 400px; display: none; z-index: 1000; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .search-item { padding: 10px; cursor: pointer; border-bottom: 1px solid #eee; }
        .search-item:hover { background: #3498db; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div id="success-alert" class="alert">✅ L'adhérent a été enregistré avec succès !</div>

    <div class="search-container">
        <label>🔍 <strong>Ré-inscription ?</strong> Rechercher un ancien adhérent :</label>
        <input type="text" id="auto-search" placeholder="Tapez le nom ou le prénom..." autocomplete="off" style="width: 100%; padding: 10px; margin-top: 10px; border-radius: 4px; border: 1px solid #ccc;">
        <div id="search-results"></div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <h2>Fiche Adhérent</h2>
        <div class="nav-links">
            <a href="admin/liste.php" style="text-decoration: none; color: #3498db; font-weight: bold;">Liste →</a>
            <a href="admin/gestion_cheques.php" style="text-decoration: none; color: #27ae60; font-weight: bold;">Chèques →</a>
            <a href="admin/gestion_especes.php" style="text-decoration: none; color: #e67e22; font-weight: bold;">Espèces →</a>
        </div>
    </div>
    
    <form action="save.php" method="POST" id="form-inscription">
        <h3>Informations de l'Adhérent</h3>
        <div class="form-group">
            <label>Nom / Prénom</label>
            <input type="text" name="nom" id="nom" placeholder="Nom" required style="width: 48%; display: inline-block;">
            <input type="text" name="prenom" id="prenom" placeholder="Prénom" required style="width: 48%; display: inline-block;">
        </div>

        <div class="form-group">
            <label>Âge</label>
            <input type="number" name="age" id="age-input" oninput="toggleTuteurSection()" required>
        </div>

        <div class="form-group">
            <label>Taille T-shirt</label>
            <select name="taille_tshirt" id="taille_tshirt">
                <option value="">-- Choisir une taille --</option>
                <option value="6ans">6 ans</option><option value="8ans">8 ans</option>
                <option value="10ans">10 ans</option><option value="12ans">12 ans</option>
                <option value="S">S</option><option value="M">M</option>
                <option value="L">L</option><option value="XL">XL</option>
            </select>
        </div>

        <div class="form-group">
            <label>Timidité (1: Très à l'aise - 10: Très timide)</label>
            <div style="display: flex; align-items: center; gap: 15px;">
                <input type="range" name="timidite" id="timidite" min="1" max="10" value="5" style="flex: 1;" oninput="this.nextElementSibling.value = this.value">
                <output style="font-weight: bold; color: #3498db;">5</output>
            </div>
        </div>

        <div class="form-group hidden" id="tel-adherent-group">
            <label>Téléphone de l'adhérent</label>
            <input type="tel" name="telephone_adherent" id="tel_adherent" placeholder="06XXXXXXXX">
        </div>

        <div class="form-group">
            <label>Groupe</label>
            <select name="groupe" id="groupe-select" onchange="updatePrice()" required>
                <option value="">-- Choisir un groupe --</option>
                <option value="baby">Baby (120€)</option>
                <option value="bambino">Bambino (120€)</option>
                <option value="benjamines">Benjamines (160€)</option>
                <option value="junior">Junior (220€)</option>
                <option value="cardio">Cardio (120€)</option>
                <option value="adulte">Adulte (120€)</option>
                <option value="cardio / adultes">Cardio / Adultes (180€)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Adresse complète</label>
            <textarea name="adresse" id="adresse" rows="2" placeholder="N°, rue, code postal, ville..."></textarea>
        </div>

        <div id="section-tuteur">
            <hr>
            <h3>Responsable Légal (Mineur)</h3>
            <div class="form-group">
                <label>Nom du responsable</label>
                <input type="text" name="responsable" id="responsable_input" placeholder="Nom complet du tuteur">
            </div>
            <div class="form-group">
                <label>Téléphone du responsable</label>
                <input type="tel" name="telephone_responsable" id="tel_responsable" placeholder="06XXXXXXXX">
            </div>
        </div>

        <hr>
        <h3>Aides & Réductions</h3>
        <div class="form-group">
            <label>Type d'aide</label>
            <select name="aide_type" id="aide-select" onchange="updatePrice()">
                <option value="aucun">Aucune aide</option>
                <option value="cjeune">Carte CJeune de Provence (-75€)</option>
                <option value="caf50">Pass CAF (-50€)</option>
                <option value="caf150">Pass CAF (-150€)</option>
                <option value="pass_sport">Pass Sport (-70€)</option>
            </select>
        </div>

        <div id="code-container" class="form-group hidden">
            <label>Code de l'aide / Numéro de carte</label>
            <input type="text" name="aide_code" id="aide_code" placeholder="Numéro obligatoire pour l'aide">
        </div>

        <hr>
        <h3>Paiement Final</h3>
        <div class="form-group">
            <label>Moyen de paiement</label>
            <select name="paiement" id="paiement-select" onchange="toggleMultiPaymentOptions()" required>
                <option value="especes">Espèces</option>
                <option value="carte">Carte Bancaire</option>
                <option value="cheque">Chèque</option>
                <option value="virement">Virement</option>
            </select>
        </div>

        <div id="multi-payment-options" class="payment-detail hidden">
            <div class="form-group">
                <label id="label-echeances">Nombre de versements :</label>
                <select name="nbr_echeances" id="nbr_echeances" onchange="updatePrice()">
                    <option value="1">En 1 fois</option>
                    <option value="2">En 2 fois</option>
                    <option value="3">En 3 fois</option>
                    <option value="4">En 4 fois</option>
                </select>
            </div>
            <div id="payment-split-detail" style="font-weight: bold; color: #3498db; margin-bottom: 10px;"></div>
            
            <label class="checkbox-group">
                <input type="checkbox" name="paiement_remis" value="1">
                <span id="text-remis">Premier versement reçu</span>
            </label>
        </div>

        <div class="form-group" style="margin-top: 20px;">
            <label>Somme totale à encaisser (€)</label>
            <input type="number" step="0.01" name="somme" id="somme-input" readonly style="background-color: #eee; font-weight: bold; font-size: 1.2em;">
            <div id="price-detail" class="price-info"></div>
        </div>

        <hr>
        <div class="payment-detail" style="background: #fff3e0; border-left: 4px solid #ff9800;">
            <label class="checkbox-group">
                <input type="checkbox" name="droit_image" value="1" required> <b>Autorisation Droit à l'image</b>
            </label>
            <label class="checkbox-group">
                <input type="checkbox" name="accept_reglement" value="1" required> <b>Règlement intérieur accepté</b>
            </label>
        </div>

        <button type="submit" style="margin-top: 20px; background-color: #2c3e50; color: white; width: 100%; padding: 15px; font-size: 1.1em; cursor: pointer; border: none; border-radius: 4px;">Enregistrer l'adhésion</button>
    </form>
</div>

<script>
    // --- GESTION DE LA RECHERCHE AUTOMATIQUE ---
    const searchInput = document.getElementById('auto-search');
    const searchResults = document.getElementById('search-results');

    searchInput.addEventListener('input', function() {
        let val = this.value;
        if (val.length > 1) {
            fetch('fetch_adherent.php?q=' + val)
                .then(res => res.json())
                .then(data => {
                    searchResults.innerHTML = '';
                    searchResults.style.display = 'block';
                    data.forEach(item => {
                        let div = document.createElement('div');
                        div.classList.add('search-item');
                        div.innerHTML = `<strong>${item.nom.toUpperCase()}</strong> ${item.prenom} (${item.groupe})`;
                        div.onclick = () => {
                            // Remplissage automatique des champs existants
                            document.getElementById('nom').value = item.nom;
                            document.getElementById('prenom').value = item.prenom;
                            document.getElementById('age-input').value = item.age;
                            document.getElementById('adresse').value = item.adresse || '';
                            document.getElementById('tel_adherent').value = item.telephone_adherent || '';
                            document.getElementById('tel_responsable').value = item.telephone || '';
                            document.getElementById('responsable_input').value = item.responsable_legal || '';
                            
                            searchResults.style.display = 'none';
                            searchInput.value = '';
                            toggleTuteurSection();
                            updatePrice();
                        };
                        searchResults.appendChild(div);
                    });
                });
        } else {
            searchResults.style.display = 'none';
        }
    });

    // --- LOGIQUE MAJEUR / MINEUR ---
    function toggleTuteurSection() {
        const age = document.getElementById('age-input').value;
        const sectionTuteur = document.getElementById('section-tuteur');
        const telAdherentGroup = document.getElementById('tel-adherent-group');
        const telAdherentInput = document.getElementById('tel_adherent');
        const telRespInput = document.getElementById('tel_responsable');
        const respInput = document.getElementById('responsable_input');

        if (age !== "" && parseInt(age) >= 18) {
            sectionTuteur.classList.add('hidden');
            telAdherentGroup.classList.remove('hidden');
            telAdherentInput.required = true;
            telRespInput.required = false;
            respInput.required = false;
        } else {
            sectionTuteur.classList.remove('hidden');
            telAdherentGroup.classList.add('hidden');
            telAdherentInput.required = false;
            telRespInput.required = true;
            respInput.required = true;
        }
    }

    // --- LOGIQUE PAIEMENT ---
    function toggleMultiPaymentOptions() {
        const paiement = document.getElementById('paiement-select').value;
        const multiDiv = document.getElementById('multi-payment-options');
        const textRemis = document.getElementById('text-remis');
        const nbrSelect = document.getElementById('nbr_echeances');
        
        // ON GARDE LE MÊME NOM POUR PHP
        nbrSelect.name = "nbr_echeances"; 

        if (paiement === 'cheque' || paiement === 'especes') {
            multiDiv.classList.remove('hidden');
            textRemis.innerText = (paiement === 'cheque') 
                ? "Les chèques ont été remis physiquement" 
                : "Le premier versement en espèces a été reçu";
        } else {
            multiDiv.classList.add('hidden');
        }
        updatePrice();
    }

    // --- CALCUL DU PRIX ---
    function updatePrice() {
        const basePrices = {
            'baby': 120, 'bambino': 120, 'benjamines': 160,
            'junior': 220, 'cardio': 120, 'adulte': 120, 'cardio / adultes': 180
        };
        const discounts = {
            'aucun': 0, 'cjeune': 75, 'caf50': 50, 'caf150': 150, 'pass_sport': 70
        };

        const selectedGroup = document.getElementById('groupe-select').value;
        const selectedAide = document.getElementById('aide-select').value;
        const modePaiement = document.getElementById('paiement-select').value;
        const priceInput = document.getElementById('somme-input');
        const detail = document.getElementById('price-detail');
        const nbrEcheances = document.getElementById('nbr_echeances').value;
        const splitDetail = document.getElementById('payment-split-detail');

        if (selectedAide !== 'aucun') {
            document.getElementById('code-container').classList.remove('hidden');
            document.getElementById('aide_code').required = true;
        } else {
            document.getElementById('code-container').classList.add('hidden');
            document.getElementById('aide_code').required = false;
        }

        if (basePrices[selectedGroup]) {
            let total = basePrices[selectedGroup] - discounts[selectedAide];
            if (total < 0) total = 0;
            priceInput.value = total;
            detail.innerHTML = `Tarif : ${basePrices[selectedGroup]}€ | Réduction : -${discounts[selectedAide]}€`;
            
            if ((modePaiement === 'cheque' || modePaiement === 'especes') && total > 0) {
                let montantEcheance = (total / nbrEcheances).toFixed(2);
                splitDetail.innerHTML = `➡️ ${nbrEcheances} mensualité(s) de ${montantEcheance}€`;
            } else {
                splitDetail.innerHTML = "";
            }
        }
    }

    window.onload = function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('status') === 'success') {
            document.getElementById('success-alert').style.display = 'block';
            setTimeout(() => { document.getElementById('success-alert').style.display = 'none'; }, 5000);
        }
        toggleTuteurSection();
        toggleMultiPaymentOptions(); 
    };
</script>

</body>
</html>