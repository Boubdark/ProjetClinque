<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config/traitement.php';

if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'medecin') {
    header('Location: ../index.php');
    exit;
}

$id_medecin = $_SESSION['infoUser']['id'];
$pdo = bdd();

/* ===============================
   AJAX : Charger consultations
================================ */
if (isset($_POST['ajax']) && $_POST['ajax'] == '1') {

    $id_patient = $_POST['id_patient'];

    $stmt = $pdo->prepare("
        SELECT id_consultation, date_consultation, motif
        FROM consultations
        WHERE id_patient = ?
        ORDER BY date_consultation DESC
    ");
    $stmt->execute([$id_patient]);
    $consultations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($consultations as $c) {
        echo '<option value="'.$c['id_consultation'].'">';
        echo htmlspecialchars($c['date_consultation'].' | '.$c['motif']);
        echo '</option>';
    }
    exit;
}

/* ===============================
   AJAX : Enregistrer ordonnance
================================ */
if (isset($_POST['save_ordonnance'])) {

    header('Content-Type: application/json');

    try {

        $id_consultation = $_POST['id_consultation'] ?? null;
        $prescription = $_POST['prescription'] ?? null;

        if (!$id_consultation || !$prescription) {
            echo json_encode(['status' => 'error', 'message' => 'Champs obligatoires manquants']);
            exit;
        }

        $ordonnance = creerOrdonnance($id_consultation, $prescription);

        if (!$ordonnance) {
            echo json_encode(['status' => 'error', 'message' => 'Erreur création ordonnance']);
            exit;
        }

        // Ajouter médicaments
        if (!empty($_POST['nom_medicament'])) {

            ajouterMedicaments(
                $ordonnance['id_ordonnance'],
                $_POST['nom_medicament'],
                $_POST['dose'],
                $_POST['frequence'],
                $_POST['duree']
            );
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Ordonnance enregistrée avec succès'
        ]);
        exit;

    } catch (Exception $e) {

        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
        exit;
    }
}

/* ===============================
   Charger patients
================================ */
$patients = getPatientsByMedecin($id_medecin);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Nouvelle Ordonnance</title>

<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div id="main-wrapper">

<?php include __DIR__ . '/partials/entete.php'; ?>
<?php include __DIR__ . '/partials/sidebar.php'; ?>

<div class="content-body">
<div class="container-fluid">

<div class="row page-titles mx-0 mb-4">
<div class="col-sm-6">
<h4>Nouvelle Ordonnance</h4>
</div>
</div>

<div class="row justify-content-center">
<div class="col-xl-8 col-lg-10 col-md-12">

<div class="card">
<div class="card-header bg-primary text-white">
<h5 class="mb-0">Formulaire d'ordonnance</h5>
</div>

<div class="card-body">

<form id="formOrdonnance">

<!-- Patient -->
<div class="mb-3">
<label>Patient</label>
<select name="id_patient" id="id_patient" class="form-select" required>
<option value="">-- Sélectionner --</option>
<?php foreach ($patients as $p): ?>
<option value="<?= $p['id_patient'] ?>">
<?= htmlspecialchars($p['nom'].' | '.$p['numero_carnet']) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<!-- Consultation -->
<div class="mb-3">
<label>Consultation</label>
<select name="id_consultation" id="id_consultation" class="form-select" required>
<option value="">-- Sélectionner consultation --</option>
</select>
</div>

<!-- Prescription -->
<div class="mb-3">
<label>Prescription</label>
<textarea name="prescription" class="form-control" rows="4" required></textarea>
</div>

<hr>
<h5>Médicaments</h5>

<div id="medicaments-container">
<div class="row mb-2">
<div class="col-md-3">
<input type="text" name="nom_medicament[]" class="form-control" placeholder="Nom médicament">
</div>
<div class="col-md-2">
<input type="text" name="dose[]" class="form-control" placeholder="Dose">
</div>
<div class="col-md-3">
<input type="text" name="frequence[]" class="form-control" placeholder="Fréquence">
</div>
<div class="col-md-2">
<input type="text" name="duree[]" class="form-control" placeholder="Durée">
</div>
</div>
</div>

<button type="button" class="btn btn-secondary mb-3" onclick="ajouterMedicament()">
+ Ajouter médicament
</button>

<div class="d-flex justify-content-between">
<button type="button" class="btn btn-success" onclick="enregistrerEtImprimer()">
Enregistrer & Imprimer
</button>
</div>

</form>

<div id="message" class="mt-3"></div>

</div>
</div>

</div>
</div>
</div>
</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

</div>

<!-- JS -->
<script src="vendor/global/global.min.js"></script>
<script src="assets/js/deznav-init.js"></script>
<script src="assets/js/custom.min.js"></script>

<script>

/* Charger consultations */
document.getElementById('id_patient').addEventListener('change', function() {

let id_patient = this.value;

fetch("", {
method: "POST",
headers: {"Content-Type": "application/x-www-form-urlencoded"},
body: "ajax=1&id_patient=" + id_patient
})
.then(response => response.text())
.then(data => {
document.getElementById('id_consultation').innerHTML =
'<option value="">-- Sélectionner consultation --</option>' + data;
});
});

/* Ajouter médicament */
function ajouterMedicament() {

let div = document.createElement('div');
div.classList.add('row','mb-2');

div.innerHTML = `
<div class="col-md-3">
<input type="text" name="nom_medicament[]" class="form-control" placeholder="Nom médicament">
</div>
<div class="col-md-2">
<input type="text" name="dose[]" class="form-control" placeholder="Dose">
</div>
<div class="col-md-3">
<input type="text" name="frequence[]" class="form-control" placeholder="Fréquence">
</div>
<div class="col-md-2">
<input type="text" name="duree[]" class="form-control" placeholder="Durée">
</div>
`;

document.getElementById('medicaments-container').appendChild(div);
}

/* Enregistrer + imprimer */
function enregistrerEtImprimer() {

let form = document.getElementById('formOrdonnance');
let formData = new FormData(form);
formData.append("save_ordonnance", "1");

fetch("", {
method: "POST",
body: formData
})
.then(response => response.text())
.then(text => {

let data;

try {
    data = JSON.parse(text);
} catch(e) {
    alert("Erreur serveur");
    return;
}

if (data.status === "success") {

document.getElementById('message').innerHTML =
'<div class="alert alert-success">'+data.message+'</div>';

/* ===========================
   PREPARATION IMPRESSION
=========================== */

let patientText =
document.getElementById('id_patient')
.options[document.getElementById('id_patient').selectedIndex].text;

let consultationText =
document.getElementById('id_consultation')
.options[document.getElementById('id_consultation').selectedIndex].text;

let prescription =
document.querySelector('[name="prescription"]').value;

let medecinNom = "<?= htmlspecialchars($_SESSION['infoUser']['nom']) ?>";

let medicamentsHTML = "";

let noms = document.getElementsByName("nom_medicament[]");
let doses = document.getElementsByName("dose[]");
let frequences = document.getElementsByName("frequence[]");
let durees = document.getElementsByName("duree[]");

for (let i = 0; i < noms.length; i++) {

if (noms[i].value.trim() !== "") {

medicamentsHTML += `
<tr>
<td>${noms[i].value}</td>
<td>${doses[i].value}</td>
<td>${frequences[i].value}</td>
<td>${durees[i].value}</td>
</tr>
`;
}
}

/* ===========================
   FENETRE IMPRESSION
=========================== */

let printWindow = window.open('', '', 'width=900,height=700');

printWindow.document.write(`
<html>
<head>
<title>Ordonnance</title>
<style>
body { font-family: Arial; margin: 40px; }
.header { text-align: center; margin-bottom: 30px; }
.logo { height: 80px; }
h2 { margin: 5px 0; }
.section { margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; }
table, th, td { border: 1px solid #000; }
th, td { padding: 8px; text-align: left; }
.footer { margin-top: 50px; text-align: right; }
</style>
</head>
<body>

<div class="header">
<img src="images/logo.png" class="logo"><br>
<h2>BM_CONNECT</h2>
</div>

<div class="section">
<strong>Médecin :</strong> ${medecinNom}
</div>

<div class="section">
<strong>Patient :</strong> ${patientText}
</div>

<div class="section">
<strong>Consultation :</strong> ${consultationText}
</div>

<div class="section">
<strong>Prescription :</strong><br>
${prescription.replace(/\n/g,"<br>")}
</div>

<div class="section">
<strong>Médicaments :</strong>
<table>
<tr>
<th>Nom</th>
<th>Dose</th>
<th>Fréquence</th>
<th>Durée</th>
</tr>
${medicamentsHTML}
</table>
</div>

<div class="footer">
Signature du médecin
</div>

</body>
</html>
`);

printWindow.document.close();

setTimeout(() => {
printWindow.print();
printWindow.close();
form.reset();
}, 500);

} else {

document.getElementById('message').innerHTML =
'<div class="alert alert-danger">'+data.message+'</div>';

}

});
}


</script>

</body>
</html>
