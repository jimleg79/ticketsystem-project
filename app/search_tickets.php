<?php

include 'db.php';

$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';
$team_filter = isset($_GET['assigned_team']) ? trim($_GET['assigned_team']) : '';
$keyword_filter = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$equipment_filter = isset($_GET['equipment_id']) ? intval($_GET['equipment_id']) : 0;

$allowed_statuses = ['open', 'in_progress', 'closed'];
$allowed_teams = ['Σ/Α&Ο', 'Σ/Η', 'Σ/Μ', 'ΕΞΩΤ.'];

$sql = "
    SELECT 
        t.*, 
        e.kks_code, 
        e.description AS equipment_description
    FROM tickets t
    LEFT JOIN equipment e ON t.equipment_id = e.id
    WHERE 1=1
";

$params = [];
$types = "";

if (!empty($status_filter) && in_array($status_filter, $allowed_statuses)) {
    $sql .= " AND t.status = ?";
    $params[] = $status_filter;
    $types .= "s";
} else {
    $status_filter = '';
}

if (!empty($team_filter) && in_array($team_filter, $allowed_teams)) {
    $sql .= " AND t.assigned_team = ?";
    $params[] = $team_filter;
    $types .= "s";
} else {
    $team_filter = '';
}

if ($equipment_filter > 0) {
    $sql .= " AND t.equipment_id = ?";
    $params[] = $equipment_filter;
    $types .= "i";
}


if (!empty($keyword_filter)) {
    $sql .= " AND (
        t.description LIKE ? 
        OR e.kks_code LIKE ? 
        OR e.description LIKE ?
    )";

    $keyword_like = "%" . $keyword_filter . "%";

    $params[] = $keyword_like;
    $params[] = $keyword_like;
    $params[] = $keyword_like;

    $types .= "sss";
}

$sql .= " ORDER BY t.created_at DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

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





?>

<!DOCTYPE html>
<html lang="el">


<head>
    <meta charset="UTF-8">
    <title>Σύστημα Διαχείρισης Αιτήσεων Εργασίας</title>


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
    margin-top: 18px;
    margin-bottom: 8px;
}


    a {
        color: #1f3b5b;
        text-decoration: none;
        font-weight: normal;
    }

    a:hover {
        text-decoration: underline;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        font-family: "Segoe UI", Arial, sans-serif;
        font-size: 14px;
        font-weight: normal;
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

    .request-number-column {
        width: 90px;
        min-width: 90px;
        max-width: 90px;
        white-space: nowrap;
        text-align: center;
        font-size: 13px;
    }

    .request-number {
        font-size: 13px;
        white-space: nowrap;
        font-weight: 700;
        color: #1f3b5b;
    }

    .ticket-link {
        font-weight: normal;
    }

    .filter-box label {
        font-weight: normal;
    }

    input, select, textarea, button {
        font-family: "Segoe UI", Arial, sans-serif;
        font-size: 14px;
        font-weight: normal;
    }

    button {
        padding: 7px 12px;
        cursor: pointer;
    }


.team-column {
    white-space: nowrap;
    min-width: 130px;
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

.filter-card {
    background-color: #ffffff;
    border: 1px solid #d9dde3;
    border-radius: 8px;
    padding: 12px 14px;
    margin-bottom: 18px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

.filter-inline {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 6px;
}

.filter-group label {
    color: #1f3b5b;
    font-weight: 600;
    white-space: nowrap;
}

.filter-group input[type="text"] {
    width: 260px;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 14px;
    padding: 7px 9px;
    border: 1px solid #cfd5dd;
    border-radius: 5px;
}

.filter-group select {
    width: 165px;
    box-sizing: border-box;
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 14px;
    padding: 7px 9px;
    border: 1px solid #cfd5dd;
    border-radius: 5px;
}

.filter-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}
.primary-button {
    background-color: #1f3b5b;
    color: white;
    border: none;
    padding: 9px 13px;
    border-radius: 5px;
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 14px;
    cursor: pointer;
}

.secondary-button {
    display: inline-block;
    background-color: #e9edf2;
    color: #1f3b5b;
    border: 1px solid #cfd5dd;
    padding: 8px 12px;
    border-radius: 5px;
    font-size: 14px;
    text-decoration: none;
}

.secondary-button:hover {
    text-decoration: none;
    filter: brightness(0.96);
}



.equipment-description-column {
    max-width: 260px;
}

.equipment-description-text {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.35;
    max-height: 2.7em;
}






</style>

  

</head>

<body>

    <h1>Αναζήτηση Αιτήσεων Εργασίας</h1>

<div class="top-nav">
    <a href="index.php">Αρχική Σελίδα</a>
    <a href="create_ticket.php">Καταχώρηση Νέας Αίτησης</a>
    <span class="inactive">Αναζήτηση Αιτήσεων</span>
    <a href="equipment_list.php">Κατάλογος Εξοπλισμού</a>
</div>



 

<div class="filter-card">
    <form method="GET" action="">

        <?php if (isset($equipment_filter) && $equipment_filter > 0): ?>
            <input type="hidden" name="equipment_id" value="<?php echo $equipment_filter; ?>">
        <?php endif; ?>

        <div class="filter-inline">

            <div class="filter-group">
                <label for="keyword">Αναζήτηση:</label>
                <input 
                    type="text" 
                    id="keyword" 
                    name="keyword" 
                    value="<?php echo htmlspecialchars($keyword_filter); ?>"
                    placeholder="Περιγραφή, KKS ή εξοπλισμός"
                >
            </div>

            <div class="filter-group">
                <label for="status">Κατάσταση:</label>
                <select id="status" name="status">
                    <option value="">Όλες</option>
                    <option value="open" <?php echo ($status_filter === 'open') ? 'selected' : ''; ?>>
                        Ανοικτές
                    </option>
                    <option value="in_progress" <?php echo ($status_filter === 'in_progress') ? 'selected' : ''; ?>>
                        Σε εξέλιξη
                    </option>
                    <option value="closed" <?php echo ($status_filter === 'closed') ? 'selected' : ''; ?>>
                        Ολοκληρωμένες
                    </option>
                </select>
            </div>

            <div class="filter-group">
                <label for="assigned_team">Συνεργείο:</label>
                <select id="assigned_team" name="assigned_team">
                    <option value="">Όλα</option>
                    <option value="Σ/Α&Ο" <?php echo ($team_filter === 'Σ/Α&Ο') ? 'selected' : ''; ?>>
                        Αυτομ. & Οργάνων
                    </option>
                    <option value="Σ/Η" <?php echo ($team_filter === 'Σ/Η') ? 'selected' : ''; ?>>
                        Ηλεκ. Ισχύος
                    </option>
                    <option value="Σ/Μ" <?php echo ($team_filter === 'Σ/Μ') ? 'selected' : ''; ?>>
                        Μηχανολογικής
                    </option>
                    <option value="ΕΞΩΤ." <?php echo ($team_filter === 'ΕΞΩΤ.') ? 'selected' : ''; ?>>
                        ext
                    </option>
                </select>
            </div>

            <div class="filter-actions">
                <button class="primary-button" type="submit">
                    Εφαρμογή
                </button>

                <a class="secondary-button" href="search_tickets.php">
                    Καθαρισμός
                </a>
            </div>

        </div>
    </form>
</div>
<?php if ($equipment_filter > 0): ?>
    <?php
        $equipment_info_stmt = $conn->prepare("
            SELECT kks_code, description 
            FROM equipment 
            WHERE id = ?
        ");
        $equipment_info_stmt->bind_param("i", $equipment_filter);
        $equipment_info_stmt->execute();
        $equipment_info_result = $equipment_info_stmt->get_result();
        $equipment_info = $equipment_info_result->fetch_assoc();
        $equipment_info_stmt->close();
    ?>



    <?php if ($equipment_info): ?>
        <p>
            <strong>Ενεργό φίλτρο εξοπλισμού:</strong>
            <?php echo htmlspecialchars($equipment_info['kks_code']); ?>
            —
            <?php echo htmlspecialchars($equipment_info['description']); ?>
            |
            <a href="search_tickets.php">Καθαρισμός φίλτρου εξοπλισμού</a>
        </p>
    <?php endif; ?>
<?php endif; ?>


    

    <table border="1" cellpadding="8" cellspacing="0">
     

 <tr>
    <th class="request-number-column">Αίτηση</th>
    <th>KKS</th>
    <th>Περιγραφή Εξοπλισμού</th>
    <th>Περιγραφή Εργασίας / Βλάβης</th>
    <th>Ημερομηνία</th>
    <th class="team-column">Αρμόδιο Συνεργείο</th>
    <th>Κατάσταση</th>
</tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    


<td class="request-number-column">
    <a class="ticket-link request-number" href="view_ticket.php?id=<?php echo $row['id']; ?>">
        <?php echo getJobRequestCode($row['id']); ?>
    </a>
</td>

<td>
    <?php if (!empty($row['kks_code'])): ?>
        <?php echo htmlspecialchars($row['kks_code']); ?>
    <?php else: ?>
        -
    <?php endif; ?>
</td>

<td class="equipment-description-column">
    <div class="equipment-description-text">
        <?php if (!empty($row['equipment_description'])): ?>
            <?php echo htmlspecialchars($row['equipment_description']); ?>
        <?php else: ?>
            -
        <?php endif; ?>
    </div>
</td>



<td>
    <?php echo htmlspecialchars($row['description']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['created_at']); ?>
</td>

<td class="team-column">
    <?php echo getTeamDisplay($row['assigned_team'], $row['contractor_name']); ?>
</td>

<td>
    <?php echo htmlspecialchars($row['status']); ?>
</td>
                </tr>
            <?php endwhile; ?>

        <?php else: ?>
            <tr>
                <td colspan="7">Δεν βρέθηκαν αιτήσεις με τα επιλεγμένα φίλτρα.</td>
            </tr>
        <?php endif; ?>

    </table>

</body>
</html>