<?php
include 'db.php';

$message = "";

$description_value = "";
$equipment_value = isset($_GET['equipment_id']) ? intval($_GET['equipment_id']) : "";

$assigned_team_value = "";
$contractor_name_value = "";

// Φόρτωση λίστας εξοπλισμού
$equipment_sql = "SELECT id, kks_code, description FROM equipment ORDER BY kks_code ASC";
$equipment_result = $conn->query($equipment_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $description = trim($_POST['description']);
    $equipment_id = intval($_POST['equipment_id']);
    $assigned_team = trim($_POST['assigned_team']);
    $contractor_name = isset($_POST['contractor_name']) ? trim($_POST['contractor_name']) : "";

    // Διατήρηση τιμών σε περίπτωση σφάλματος
    $description_value = $description;
    $equipment_value = $equipment_id;
    $assigned_team_value = $assigned_team;
    $contractor_name_value = $contractor_name;

    $allowed_teams = ['Σ/Α&Ο', 'Σ/Η', 'Σ/Μ', 'ΕΞΩΤ.'];

    if (empty($description) || $equipment_id <= 0 || !in_array($assigned_team, $allowed_teams)) {
        $message = "Συμπληρώστε όλα τα υποχρεωτικά πεδία.";
    } else {

        // Έλεγχος ότι ο εξοπλισμός υπάρχει στη βάση
        $check_stmt = $conn->prepare("SELECT id FROM equipment WHERE id = ?");
        $check_stmt->bind_param("i", $equipment_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows == 0) {
            $message = "Ο επιλεγμένος εξοπλισμός δεν είναι έγκυρος.";
        }

        $check_stmt->close();

        if ($assigned_team !== 'ΕΞΩΤ.') {
            $contractor_name = null;
        } else {
            if (empty($contractor_name)) {
                $message = "Παρακαλώ συμπληρώστε την εταιρεία του εξωτερικού αναδόχου.";
            }
        }

        if (empty($message)) {
            $stmt = $conn->prepare("
                INSERT INTO tickets 
                (description, equipment_id, status, assigned_team, contractor_name) 
                VALUES (?, ?, 'open', ?, ?)
            ");

            $stmt->bind_param(
                "siss",
                $description,
                $equipment_id,
                $assigned_team,
                $contractor_name
            );

            if ($stmt->execute()) {
                header("Location: search_tickets.php");
                exit();
            } else {
                $message = "Σφάλμα κατά την καταχώρηση της αίτησης.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Καταχώρηση Νέας Αίτησης</title>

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
        }

  ;      .subtitle {
  ;          color: #555;
  ;          margin-bottom: 25px;
  ;      }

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

        .nav-links a {
            margin-right: 12px;
        }

        .form-card {
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 24px;
            max-width: 820px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .form-row {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #1f3b5b;
            margin-bottom: 6px;
        }

        select,
        textarea,
        input[type="text"] {
            width: 100%;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            padding: 9px 10px;
            border: 1px solid #cfd5dd;
            border-radius: 5px;
            background-color: #fff;
            color: #222;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        select:focus,
        textarea:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #1f3b5b;
            box-shadow: 0 0 0 2px rgba(31, 59, 91, 0.12);
        }

        .help-text {
            display: block;
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }

        .message-error {
            background-color: #ffe6e6;
            color: #9b0000;
            border: 1px solid #e5b5b5;
            border-radius: 5px;
            padding: 10px 12px;
            margin-bottom: 18px;
        }

        .button-row {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 22px;
        }

        .primary-button {
            background-color: #1f3b5b;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 5px;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            cursor: pointer;
        }

        .primary-button:hover {
            background-color: #162b43;
        }

        .secondary-link {
            color: #1f3b5b;
            font-size: 14px;
        }

        .required {
            color: #9b0000;
        }
    

.equipment-row {
    display: flex;
    gap: 10px;
    align-items: flex-start;
}

.equipment-row select {
    flex: 1;
}

.equipment-search-button {
    background-color: #1f3b5b;
    color: white;
    border: none;
    padding: 9px 13px;
    border-radius: 5px;
    font-family: "Segoe UI", Arial, sans-serif;
    font-size: 14px;
    cursor: pointer;
    white-space: nowrap;
}

.equipment-search-button:hover {
    background-color: #162b43;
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

    <h1>Καταχώρηση Νέας Αίτησης Εργασίας</h1>
<div class="top-nav">
    
    <a href="index.php">Αρχική Σελίδα</a>
    <span class="inactive">Καταχώρηση Νέας Αίτησης</span>
    <a href="search_tickets.php">Αναζήτηση Αιτήσεων</a>
    <a href="equipment_list.php">Κατάλογος Εξοπλισμού</a>
</div>


    
    <div class="form-card">

        <h2>Στοιχεία Αίτησης</h2>

        <?php if (!empty($message)): ?>
            <div class="message-error">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-row">
    <label for="equipment_id">
        Εξοπλισμός <span class="required">*</span>
    </label>

    <div class="equipment-row">
        <select id="equipment_id" name="equipment_id" required>
            <option value="">-- Επιλέξτε εξοπλισμό --</option>

            <?php if ($equipment_result && $equipment_result->num_rows > 0): ?>
                <?php while($equipment = $equipment_result->fetch_assoc()): ?>
                    <option 
                        value="<?php echo $equipment['id']; ?>"
                        <?php echo ((string)$equipment_value === (string)$equipment['id']) ? 'selected' : ''; ?>
                    >
                        <?php 
                            echo htmlspecialchars($equipment['kks_code']) 
                            . " — " 
                            . htmlspecialchars($equipment['description']); 
                        ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <button
            type="button"
            class="equipment-search-button"
            onclick="openEquipmentSearch()"
        >
            Αναζήτηση
        </button>
    </div>

    <span class="help-text">
        Επιλέξτε τον εξοπλισμό από τη λίστα ή χρησιμοποιήστε την αναζήτηση βάσει KKS / περιγραφής.
    </span>
</div>

            <div class="form-row">
                <label for="description">
                    Γενική Περιγραφή Αίτησης <span class="required">*</span>
                </label>

                <textarea 
                    id="description" 
                    name="description" 
                    required
                    placeholder="Περιγράψτε συνοπτικά το πρόβλημα, την ανάγκη ή την εργασία που απαιτείται."
                ><?php echo htmlspecialchars($description_value); ?></textarea>

                <span class="help-text">
                    Η περιγραφή θα εμφανίζεται στον πίνακα αναζήτησης αιτήσεων.
                </span>
            </div>

            <div class="form-row">
                <label for="assigned_team">
                    Αρμόδιο Συνεργείο <span class="required">*</span>
                </label>

                <select id="assigned_team" name="assigned_team" required onchange="toggleContractorField()">
                    <option value="">-- Επιλέξτε αρμόδιο συνεργείο --</option>

                    <option value="Σ/Α&Ο" <?php echo ($assigned_team_value === 'Σ/Α&Ο') ? 'selected' : ''; ?>>
                        Αυτομ. & Οργάνων
                    </option>

                    <option value="Σ/Η" <?php echo ($assigned_team_value === 'Σ/Η') ? 'selected' : ''; ?>>
                        Ηλεκ. Ισχύος
                    </option>

                    <option value="Σ/Μ" <?php echo ($assigned_team_value === 'Σ/Μ') ? 'selected' : ''; ?>>
                        Μηχανολογικής
                    </option>

                    <option value="ΕΞΩΤ." <?php echo ($assigned_team_value === 'ΕΞΩΤ.') ? 'selected' : ''; ?>>
                        ext - Εξωτερικός Ανάδοχος
                    </option>
                </select>

                <span class="help-text">
                    Επιλέξτε το συνεργείο που έχει την ευθύνη χειρισμού της αίτησης.
                </span>
            </div>

            <div class="form-row" id="contractor_field" style="display:none;">
                <label for="contractor_name">
                    Εταιρεία Αναδόχου <span class="required">*</span>
                </label>

                <input 
                    type="text" 
                    id="contractor_name" 
                    name="contractor_name" 
                    value="<?php echo htmlspecialchars($contractor_name_value); ?>"
                    placeholder="π.χ. TEXNAVA S.A."
                >

                <span class="help-text">
                    Συμπληρώνεται μόνο όταν η αίτηση ανατίθεται σε εξωτερικό ανάδοχο.
                </span>
            </div>

            <div class="button-row">
                <button class="primary-button" type="submit">
                    Υποβολή Αίτησης
                </button>

                <a class="secondary-link" href="search_tickets.php">
                    Επιστροφή στη λίστα αιτήσεων
                </a>
            </div>

        </form>

    </div>

    <script>
        function toggleContractorField() {
            var team = document.getElementById("assigned_team").value;
            var contractorField = document.getElementById("contractor_field");
            var contractorInput = document.getElementById("contractor_name");

            if (team === "ΕΞΩΤ.") {
                contractorField.style.display = "block";
                contractorInput.required = true;
            } else {
                contractorField.style.display = "none";
                contractorInput.required = false;
                contractorInput.value = "";
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            toggleContractorField();
        });



function openEquipmentSearch() {
    window.open(
        "equipment_search.php",
        "equipmentSearch",
        "width=900,height=650,scrollbars=yes,resizable=yes"
    );
}

function setEquipmentFromSearch(equipmentId) {
    var equipmentSelect = document.getElementById("equipment_id");

    if (equipmentSelect) {
        equipmentSelect.value = equipmentId;
        equipmentSelect.dispatchEvent(new Event("change"));
    }
}




    </script>

</body>
</html>