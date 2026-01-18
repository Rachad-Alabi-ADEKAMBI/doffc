<?php
// -------------------------------------------
// CONFIGURATION
// -------------------------------------------
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "doffc";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Erreur DB : " . $conn->connect_error);
}

$message = "";
$editData = null;

$categories = [
    1 => "Textes complets",
    2 => "Achats de marchandises",
    3 => "Matériel et fournitures",
    4 => "Salaire du personnel",
    5 => "Loyers et charges locatives",
    6 => "Frais de transport",
    7 => "Internet / Eau / Électricité",
    8 => "Entretien et réparations",
    9 => "Services extérieurs",
    10 => "Autres"
];

// -------------------------------------------
// SUPPRESSION
// -------------------------------------------
if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $message = "Dépense supprimée.";
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// -------------------------------------------
// RÉCUPÉRATION POUR MODIFICATION
// -------------------------------------------
if (isset($_GET["edit"])) {
    $id = intval($_GET["edit"]);
    $stmt = $conn->prepare("SELECT * FROM expenses WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

// -------------------------------------------
// INSERTION OU MODIFICATION
// -------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id        = isset($_POST["id"]) ? intval($_POST["id"]) : null;
    $date      = trim($_POST["date"]);
    $type_id   = intval($_POST["type_id"]);
    $comment   = trim($_POST["comment"]);
    $amount    = floatval($_POST["amount"]);
    $created_at = date("Y-m-d H:i:s");
    $imageName = $_POST["old_image"] ?? null;

    // Upload image si nouvelle
    if (!empty($_FILES["image"]["name"])) {
        $cleanName = preg_replace("/[^a-zA-Z0-9\._-]/", "_", $_FILES["image"]["name"]);
        $imageName = time() . "_" . $cleanName;
        move_uploaded_file($_FILES["image"]["tmp_name"], "images/" . $imageName);
    }

    // INSERT
    if (!$id) {
        $stmt = $conn->prepare("
            INSERT INTO expenses (created_at, date, type_id, comment, image, amount)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssissd", $created_at, $date, $type_id, $comment, $imageName, $amount);
        $stmt->execute();
        $message = "Dépense enregistrée.";
    }

    // UPDATE
    else {
        $stmt = $conn->prepare("
            UPDATE expenses 
            SET date=?, type_id=?, comment=?, image=?, amount=? 
            WHERE id=?
        ");
        $stmt->bind_param("sissdi", $date, $type_id, $comment, $imageName, $amount, $id);
        $stmt->execute();
        $message = "Dépense modifiée.";
    }

    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// -------------------------------------------
// RÉCUPÉRATION LISTE
// -------------------------------------------
$result = $conn->query("SELECT * FROM expenses ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des dépenses</title>

    <style>
        body {
            font-family: Arial;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }

        .page {
            display: flex;
            gap: 25px;
        }

        .left {
            flex: 1;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            height: max-content;
        }

        .right {
            flex: 0.7;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 15px
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left
        }

        th {
            background: #f3f4f6;
            font-weight: 600
        }

        tr:hover {
            background: #fafafa
        }

        a.btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            margin-right: 5px;
        }

        .edit {
            background: #059669
        }

        .delete {
            background: #dc2626
        }

        .edit:hover {
            background: #047857
        }

        .delete:hover {
            background: #b91c1c
        }

        img {
            width: 60px;
            border-radius: 6px
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8
        }

        .message {
            background: #d1fae5;
            border-left: 5px solid #10b981;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            color: #065f46;
            animation: fadeout 3s forwards;
        }

        @keyframes fadeout {
            0% {
                opacity: 1
            }

            70% {
                opacity: 1
            }

            100% {
                opacity: 0
            }
        }
    </style>
</head>

<body>

    <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="page">

        <!-- ---------------- LEFT : TABLEAU ---------------- -->
        <div class="left">
            <h2>Historique des dépenses</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date</th>
                        <th>Catégorie</th>
                        <th>Montant</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row["id"] ?></td>
                            <td><?= htmlspecialchars($row["date"]) ?></td>
                            <td><?= htmlspecialchars($categories[$row["type_id"]]) ?></td>
                            <td><?= number_format($row["amount"], 0, ',', ' ') ?> FCFA</td>
                            <td>
                                <?php if ($row["image"]): ?>
                                    <img src="images/<?= htmlspecialchars($row["image"]) ?>" alt="">
                                <?php else: ?> -
                                <?php endif; ?>
                            </td>
                            <td>
                                <a class="btn edit" href="?edit=<?= $row["id"] ?>">Modifier</a>
                                <a class="btn delete" href="?delete=<?= $row["id"] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- ---------------- RIGHT : FORMULAIRE ---------------- -->
        <div class="right">
            <h2><?= $editData ? "Modifier la dépense" : "Nouvelle dépense" ?></h2>

            <form method="post" enctype="multipart/form-data">
                <?php if ($editData): ?>
                    <input type="hidden" name="id" value="<?= $editData['id'] ?>">
                    <input type="hidden" name="old_image" value="<?= $editData['image'] ?>">
                <?php endif; ?>

                <label>Date</label>
                <input type="date" name="date" required
                    value="<?= $editData['date'] ?? '' ?>">

                <label>Catégorie</label>
                <select name="type_id" required>
                    <?php foreach ($categories as $id => $label): ?>
                        <option value="<?= $id ?>"
                            <?= isset($editData) && $editData['type_id'] == $id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Commentaire</label>
                <textarea name="comment" rows="3"><?= $editData['comment'] ?? '' ?></textarea>

                <label>Montant (FCFA)</label>
                <input type="number" step="0.01" name="amount" required
                    value="<?= $editData['amount'] ?? '' ?>">

                <label>Fichier justificatif (laisser vide pour garder l’ancienne)</label>
                <input type="file" name="image" accept="image/*,application/pdf">

                <?php if ($editData && $editData["image"]): ?>
                    <p>Image actuelle :</p>
                    <img src="images/<?= htmlspecialchars($editData['image']) ?>" width="80">
                <?php endif; ?>

                <button type="submit">
                    <?= $editData ? "Mettre à jour" : "Enregistrer" ?>
                </button>
            </form>

        </div>

    </div>

</body>

</html>