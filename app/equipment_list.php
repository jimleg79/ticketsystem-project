<?php
include 'db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "
    SELECT 
        e.id,
        e.kks_code,
        e.description,
        SUM(CASE WHEN t.status = 'open' THEN 1 ELSE 0 END) AS open_count,
        SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_count,
        SUM(CASE WHEN t.status = 'closed' THEN 1 ELSE 0 END) AS closed_count
    FROM equipment e
    LEFT JOIN tickets t ON t.equipment_id = e.id
    WHERE 1=1
";

$params = [];
$types = "";

if (!empty($q)) {
    $sql .= " AND (e.kks_code LIKE ? OR e.description LIKE ?)";
    $search = "%" . $q . "%";
    $params[] = $search;
    $params[] = $search;
    $types .= "ss";
}

$sql .= "
    GROUP BY e.id, e.kks_code, e.description
    ORDER BY e.kks_code ASC
";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Κατάλογος Εξοπλισμού</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            color: #222;
            background-color: #f7f8fa;
            margin: 30px;
        }

        h1 {
            color: #1f3b5b;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #555;
            margin-bottom: 25px;
        }

        a {
            color: #1f3b5b;
            text-decoration: none;
            font-weight: normal;
        }

        a:hover {
            text-decoration: underline;
        }

        .nav-links {
            margin-bottom: 25px;
        }

        .search-card {
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 22px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        input[type="text"] {
            width: 420px;
            max-width: 100%;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            padding: 9px 10px;
            border: 1px solid #cfd5dd;
            border-radius: 5px;
        }

        button,
        .button-link {
            display: inline-block;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 13px;
            padding: 8px 11px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
        }

        .primary-button {
            background-color: #1f3b5b;
            color: white;
        }

        .secondary-button {
            background-color: #e9edf2;
            color: #1f3b5b;
            border: 1px solid #cfd5dd;
        }

        .primary-button:hover,
        .secondary-button:hover {
            text-decoration: none;
            filter: brightness(0.96);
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

        .count-column {
            text-align: center;
            width: 95px;
            white-space: nowrap;
        }

        .actions-column {
            width: 240px;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: nowrap;
        }


.top-nav {
    margin-top: 10px;
    margin-bottom: 28px;
    padding: 10px 0;
    border-top: 1px solid #d9dde3;
    border-bottom: 1px solid #d9dde3;
    display: flex;
    gap: 18px;
    align-items: center;
    flex-wrap: wrap;
}

.top-nav a {
    color: #1f3b5b;
    text-decoration: none;
    font-size: 14px;
    white-space: nowrap;
}

.top-nav a:hover {
    text-decoration: underline;
}

.top-nav .inactive {
    color: #a7adb5;
    font-size: 14px;
    white-space: nowrap;
}





    </style>
</head>

<body>

    <h1>Κατάλογος Εξοπλισμού</h1>

<div class="top-nav">
    <a href="index.php">Αρχική Σελίδα</a>
    <a href="create_ticket.php">Καταχώρηση Νέας Αίτησης</a>
    <a href="search_tickets.php">Αναζήτηση Αιτήσεων</a>
    <span class="inactive">Κατάλογος Εξοπλισμού</span>
    
</div>



    <div class="search-card">
        <form method="GET" action="">
            <input
                type="text"
                name="q"
                value="<?php echo htmlspecialchars($q); ?>"
                placeholder="Αναζήτηση με KKS ή περιγραφή εξοπλισμού"
            >

            <button class="primary-button" type="submit">
                Αναζήτηση
            </button>

            <a class="button-link secondary-button" href="equipment_list.php">
                Καθαρισμός
            </a>
        </form>
    </div>

    <table>
        <tr>
            <th class="kks-column">KKS</th>
            <th>Περιγραφή Εξοπλισμού</th>
            <th class="count-column">Ανοικτές</th>
            <th class="count-column">Σε εξέλιξη</th>
            <th class="count-column">Ολοκληρωμένες</th>
            <th class="actions-column">Ενέργειες</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td class="kks-column">
                        <?php echo htmlspecialchars($row['kks_code']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row['description']); ?>
                    </td>

                    <td class="count-column">
                        <?php echo (int)$row['open_count']; ?>
                    </td>

                    <td class="count-column">
                        <?php echo (int)$row['in_progress_count']; ?>
                    </td>

                    <td class="count-column">
                        <?php echo (int)$row['closed_count']; ?>
                    </td>

                    <td class="actions-column">
                        <div class="action-buttons">
                            <a 
                                class="button-link primary-button" 
                                href="create_ticket.php?equipment_id=<?php echo (int)$row['id']; ?>"
                            >
                                Νέα Αίτηση
                            </a>

                            <a 
                                class="button-link secondary-button" 
                                href="search_tickets.php?equipment_id=<?php echo (int)$row['id']; ?>"
                            >
                                Αιτήσεις
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>

        <?php else: ?>
            <tr>
                <td colspan="6">Δεν βρέθηκε εξοπλισμός με τα επιλεγμένα κριτήρια.</td>
            </tr>
        <?php endif; ?>
    </table>

</body>
</html>