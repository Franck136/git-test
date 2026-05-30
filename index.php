<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <header>


    </header>
    <main>

    <!-- Liste des factures -->
        <div class="container" id="tableapp">
            <h1>Liste des Factures</h1><hr>
            <table border="1" cellspacing="0" cellpadding="4">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Ref</th>
                        <th>Client</th>
                        <th>telephone</th>
                        <th>Produit</th>
                        <th>pu</th>
                        <th>Quantite</th>
                        <th>Montant </th>
                        <th>Date</th>
                        <th>Option</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>CLI-0001</td>
                        <td>TOTO</td>
                        <td>674230123</td>
                        <td>CLE USB</td>
                        <td>2000</td>
                        <td>2</td>
                        <td>4000</td>
                        <td>26/05/2026</td>
                        <td>
                            <a href="#">Modifier</a>
                            <a href="#">Supprimmer</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Ajouter une facture -->
        <div id="formapp">
            <h2>Enregistrer un Achat</h2>
    <div class="container">
        <form action="#" method="post" name="form">
            <div  id="Container_client" class="field">
                <label for="client">Client : <span class="required">*</span></label>
                <input type="text" name="client" id="client">
            </div>
            <div  id="Container_telephone" class="field">
                <label for="tel">Telephone : <span class="required">*</span></label>
                <input type="text" name="tel" id="tel">
            </div>
            <div class="field">
                produit : <span class="required">*</span>
                <select name="produit" id="produit">
                    <optgroup>
                        <option value="USB">Cle USB</option>
                        <option value="USB">Cle USB</option>
                        <option value="USB">Cle USB</option>
                        <option value="USB">Cle USB</option>
                    </optgroup>
                </select>
            </div>
            <div  id="Container_pu" class="field">
                <label for="pu">prix unitaire : <span class="required">*</span></label>
                <input type="number" name="pu" id="pu">
            </div>
            <div  id="Container_qte" class="field">
                <label for="qte">Quantite : <span class="required">*</span></label>
                <input type="number" name="qte" id="qte">
            </div>
            <div  id="Container_date" class="field">
                <label for="pu">Date : <span class="required">*</span></label>
                <input type="number" name="date" id="date">
            </div>
            <button type ="submit" name="enregistrer" id="enregister">Enregistrer</button>
            <div class="error">Nom du client invalide!</div>
        </form>
    </div>
        </div>
    </main>
    <footer>
        <div class="container">
            <div class="social">
                <a href="#">Facebook</a>
                <a href="#">Instagram</a>
                <a href="#">X</a>
            </div>
            <div class="copyright">&copy; Copyright 2026| IUES/INSAM</div>
        </div>
    </footer>
</body>
</html>