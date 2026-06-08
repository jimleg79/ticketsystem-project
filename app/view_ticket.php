<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Μη έγκυρο αίτημα.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT 
        t.*,
        e.kks_code,
        e.description AS equipment_description
    FROM tickets t
    LEFT JOIN equipment e ON t.equipment_id = e.id
    WHERE t.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Η αίτηση δεν βρέθηκε.");
}

$ticket = $result->fetch_assoc();

function getJobRequestCode($id) {
    return 'JRQ-' . str_pad($id, 4, '0', STR_PAD_LEFT);
}

function getTeamDisplay($assigned_team, $contractor_name) {
    switch ($assigned_team) {
        case 'Σ/Α&Ο':
            return 'Αυτομ. & Οργάνων';

        case 'Σ/Η':
            return 'Ηλεκ. Ισχύος';

        case 'Σ/Μ':
            return 'Μηχανολογικής';

        case 'ΕΞΩΤ.':
            if (!empty($contractor_name)) {
                return 'ext - ' . htmlspecialchars($contractor_name);
            }
            return 'ext';

        default:
            return '-';
    }
}

function getStatusDisplay($status) {
    switch ($status) {
        case 'open':
            return 'Ανοικτή';

        case 'in_progress':
            return 'Σε εξέλιξη';

        case 'closed':
            return 'Ολοκληρωμένη';

        default:
            return $status;
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Λεπτομέρειες Αίτησης</title>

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

        h2 {
            color: #1f3b5b;
            font-weight: 600;
            margin-top: 0;
            margin-bottom: 16px;
        }

        a {
            color: #1f3b5b;
            text-decoration: none;
            font-weight: normal;
        }

        a:hover {
            text-decoration: underline;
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

        .details-card {
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 22px 24px;
            max-width: 900px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            margin-bottom: 22px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 170px 1fr;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #eef0f3;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #1f3b5b;
            font-weight: 600;
        }

        .detail-value {
            font-weight: normal;
        }

        .request-number {
            font-weight: 700;
            color: #1f3b5b;
        }

        .form-card {
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 20px 24px;
            max-width: 900px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .status-form {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        select {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            padding: 8px 10px;
            border: 1px solid #cfd5dd;
            border-radius: 5px;
            min-width: 180px;
        }

        button {
            background-color: #1f3b5b;
            color: white;
            border: none;
            padding: 9px 14px;
            border-radius: 5px;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            cursor: pointer;
        }

        button:hover {
            background-color: #162b43;
        }
    </style>
</head>

<body>

    <h1>Λεπτομέρειες Αίτησης</h1>

    <div class="top-nav">
        <a href="index.php">Αρχική Σελίδα</a>
        <a href="create_ticket.php">Καταχώρηση Νέας Αίτησης</a>
        <a href="search_tickets.php">Αναζήτηση Αιτήσεων</a>
        <a href="equipment_list.php">Κατάλογος Εξοπλισμού</a>
    </div>

    <div class="details-card">

        <div class="detail-row">
            <div class="detail-label">Αριθμός Αίτησης:</div>
            <div class="detail-value request-number">
                <?php echo getJobRequestCode($ticket['id']); ?>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Εξοπλισμός:</div>
            <div class="detail-value">
                <?php if (!empty($ticket['kks_code'])): ?>
                    <?php echo htmlspecialchars($ticket['kks_code']); ?>
                    —
                    <?php echo htmlspecialchars($ticket['equipment_description']); ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Γενική Περιγραφή:</div>
            <div class="detail-value">
                <?php echo nl2br(htmlspecialchars($ticket['description'])); ?>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Κατάσταση:</div>
            <div class="detail-value">
                <?php echo htmlspecialchars(getStatusDisplay($ticket['status'])); ?>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Αρμόδιο Συνεργείο:</div>
            <div class="detail-value">
                <?php echo getTeamDisplay($ticket['assigned_team'], $ticket['contractor_name']); ?>
            </div>
        </div>

        <div class="detail-row">
            <div class="detail-label">Ημερομηνία Δημιουργίας:</div>
            <div class="detail-value">
                <?php echo htmlspecialchars($ticket['created_at']); ?>
            </div>
        </div>

    </div>

    <div class="form-card">
        <h2>Αλλαγή Κατάστασης</h2>

        <form class="status-form" method="POST" action="update_ticket.php">
            <input type="hidden" name="id" value="<?php echo $ticket['id']; ?>">

            <select name="status">
                <option value="open" <?php echo ($ticket['status'] == 'open') ? 'selected' : ''; ?>>
                    Ανοικτή
                </option>

                <option value="in_progress" <?php echo ($ticket['status'] == 'in_progress') ? 'selected' : ''; ?>>
                    Σε εξέλιξη
                </option>

                <option value="closed" <?php echo ($ticket['status'] == 'closed') ? 'selected' : ''; ?>>
                    Ολοκληρωμένη
                </option>
            </select>

            <button type="submit">Ενημέρωση</button>
        </form>
    </div>

</body>
</html>