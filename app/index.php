<?php
include 'db.php';

$total_count = 0;
$open_count = 0;
$in_progress_count = 0;
$closed_count = 0;

$stats_sql = "
    SELECT 
        COUNT(*) AS total_count,
        SUM(CASE WHEN status = 'open' THEN 1 ELSE 0 END) AS open_count,
        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_count,
        SUM(CASE WHEN status = 'closed' THEN 1 ELSE 0 END) AS closed_count
    FROM tickets
";

$stats_result = $conn->query($stats_sql);

if ($stats_result && $stats_row = $stats_result->fetch_assoc()) {
    $total_count = $stats_row['total_count'] ?? 0;
    $open_count = $stats_row['open_count'] ?? 0;
    $in_progress_count = $stats_row['in_progress_count'] ?? 0;
    $closed_count = $stats_row['closed_count'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Αρχική Σελίδα - Σύστημα Αιτήσεων Εργασίας</title>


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

     ;   .subtitle {
     ;       color: #555;
     ;       margin-bottom: 30px;
     ;   }

        .menu-container {
            display: flex;
            gap: 20px;
            margin-bottom: 35px;
            flex-wrap: wrap;
        }

        .menu-card {
            display: block;
            width: 260px;
            min-height: 95px;
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 20px;
            text-decoration: none;
            color: #222;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .menu-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.12);
            text-decoration: none;
        }

        .menu-title {
            display: block;
            font-size: 17px;
            font-weight: 600;
            color: #1f3b5b;
            margin-bottom: 8px;
        }

        .menu-description {
            display: block;
            font-size: 13px;
            font-weight: normal;
            color: #555;
            line-height: 1.4;
        }

        .stats-container {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
        }

        .stat-box {
            background-color: #ffffff;
            border: 1px solid #d9dde3;
            border-radius: 8px;
            padding: 18px 22px;
            min-width: 180px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .stat-label {
            display: block;
            font-size: 13px;
            font-weight: normal;
            color: #555;
            margin-bottom: 8px;
        }

        .stat-number {
            display: block;
            font-size: 28px;
            font-weight: 600;
            color: #1f3b5b;
        }

        .section-title {
            color: #1f3b5b;
            font-size: 20px;
            font-weight: 600;
            margin-top: 30px;
            margin-bottom: 15px;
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

    <h1>Σύστημα Διαχείρισης Αιτήσεων Εργασίας</h1>

<div class="top-nav">
    <span class="inactive">Αρχική Σελίδα</span>
    <a href="create_ticket.php">Καταχώρηση Νέας Αίτησης</a>
    <a href="search_tickets.php">Αναζήτηση Αιτήσεων</a>
    <a href="equipment_list.php">Κατάλογος Εξοπλισμού</a>
</div>





    <div class="menu-container">

        <a class="menu-card" href="create_ticket.php">
            <span class="menu-title">Καταχώρηση Νέας Αίτησης</span>
            <span class="menu-description">
                Δημιουργία νέας αίτησης εργασίας με επιλογή εξοπλισμού, γενική περιγραφή και αρμόδιο συνεργείο.
            </span>
        </a>

        <a class="menu-card" href="search_tickets.php">
            <span class="menu-title">Αναζήτηση Αιτήσεων</span>
            <span class="menu-description">
                Προβολή, φιλτράρισμα και αναζήτηση όλων των καταχωρημένων αιτήσεων εργασίας.
            </span>
        </a>


<a class="menu-card" href="equipment_list.php">
    <span class="menu-title">Κατάλογος Εξοπλισμού</span>
    <span class="menu-description">
        Προβολή εξοπλισμού, αριθμού αιτήσεων ανά κατάσταση και άμεση δημιουργία νέας αίτησης ανά KKS.
    </span>
</a>





    </div>

    <div class="section-title">Συγκεντρωτικές Ενδείξεις</div>

    <div class="stats-container">

        <div class="stat-box">
            <span class="stat-label">Συνολικές Αιτήσεις</span>
            <span class="stat-number"><?php echo $total_count; ?></span>
        </div>

      

        <div class="stat-box">
            <span class="stat-label">Ανοικτές Αιτήσεις</span>
            <span class="stat-number"><?php echo $open_count; ?></span>
        </div>

        <div class="stat-box">
            <span class="stat-label">Αιτήσεις σε Εξέλιξη</span>
            <span class="stat-number"><?php echo $in_progress_count; ?></span>
        </div>

          <div class="stat-box">
            <span class="stat-label">Ολοκληρωμένες Αιτήσεις</span>
            <span class="stat-number"><?php echo $closed_count; ?></span>
        </div>


    </div>

</body>
</html>
