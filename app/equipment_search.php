<?php
include 'db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (!empty($q)) {
    $search = "%" . $q . "%";

    $stmt = $conn->prepare("
        SELECT id, kks_code, description
        FROM equipment
        WHERE kks_code LIKE ? OR description LIKE ?
        ORDER BY kks_code ASC
    ");

    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("
        SELECT id, kks_code, description
        FROM equipment
        ORDER BY kks_code ASC
        LIMIT 50
    ");
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Αναζήτηση Εξοπλισμού</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            color: #222;
            background-color: #f7f8fa;
            margin: 25px;
        }

        h1 {
            color: #1f3b5b;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #555;
            margin-bottom: 20px;
        }

        .search-card {
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        input[type="text"] {
            width: 70%;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            padding: 9px 10px;
            border: 1px solid #cfd5dd;
            border-radius: 5px;
        }

        button {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            padding: 9px 13px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }

        .primary-button {
            background-color: #1f3b5b;
            color: white;
        }

        .select-button {
            background-color: #1f3b5b;
            color: white;
            white-space: nowrap;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        th {
            background-color: #1f3b5b;
            color: white;
            padding: 9px;
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px;
            vertical-align: top;
            font-weight: normal;
        }

        tr:nth-child(even) {
            background-color: #f4f6f8;
        }

        .kks-column {
            white-space: nowrap;
            width: 140px;
        }

        .action-column {
            width: 90px;
            text-align: center;
        }

        .no-results {
            background-color: #fff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 15px;
        }







    </style>
</head>

<body>

    <h1>Αναζήτηση Εξοπλισμού</h1>

    <p class="subtitle">
        Αναζήτηση εξοπλισμού βάσει κωδικού KKS ή περιγραφής.
    </p>

    <div class="search-card">
        <form method="GET" action="">
            <input
                type="text"
                name="q"
                value="<?php echo htmlspecialchars($q); ?>"
                placeholder="Πληκτρολογήστε KKS ή περιγραφή εξοπλισμού"
                autofocus
            >

            <button class="primary-button" type="submit">
                Αναζήτηση
            </button>
        </form>
    </div>

    <?php if ($result && $result->num_rows > 0): ?>

        <table>
            <tr>
                <th class="kks-column">KKS</th>
                <th>Περιγραφή Εξοπλισμού</th>
                <th class="action-column">Επιλογή</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="kks-column">
                        <?php echo htmlspecialchars($row['kks_code']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['description']); ?>
                    </td>

                    <td class="action-column">
                        <button
                            class="select-button"
                            type="button"
                            onclick="chooseEquipment(<?php echo (int)$row['id']; ?>)"
                        >
                            Επιλογή
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

    <?php else: ?>

        <div class="no-results">
            Δεν βρέθηκε εξοπλισμός με τα συγκεκριμένα κριτήρια.
        </div>

    <?php endif; ?>

    <script>
        function chooseEquipment(equipmentId) {
            if (
                window.opener &&
                !window.opener.closed &&
                typeof window.opener.setEquipmentFromSearch === "function"
            ) {
                window.opener.setEquipmentFromSearch(equipmentId);
                window.close();
            } else {
                alert("Η σελίδα καταχώρησης αίτησης δεν είναι ανοικτή ή δεν μπορεί να ενημερωθεί.");
            }
        }
    </script>

</body>
</html>