<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

//$page = 'degrowth'; // this is used to highlight the header, choose the thoughts category, and do the highlights for the 'back to' buttons

if (!isset($file_name) || empty($file_name)) {
    die("Error: file name is not provided");
}


try {

    if (isset($_GET['draft']) && is_numeric($_GET['draft'])) {

        $dbPath = '../database/drafts.db';
        if (!file_exists($dbPath)) {
            die("Error: Database file not found at $dbPath");
        }

        $db = new PDO("sqlite:$dbPath");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $requestedDraft = (int)$_GET['draft'];
    
        // Use a CASE expression to handle all scenarios in one query
        $query = "
            SELECT *,
                (SELECT MAX(draft) FROM $page WHERE file_name = :file_name) AS max_draft,
                CASE
                    WHEN EXISTS(SELECT 1 FROM $page WHERE file_name = :file_name AND draft = :requested_draft)
                    THEN :requested_draft
                    ELSE (
                        SELECT COALESCE(
                            (SELECT MAX(draft) FROM $page WHERE file_name = :file_name AND draft < :requested_draft),
                            (SELECT MIN(draft) FROM $page WHERE file_name = :file_name)
                        )
                    )
                END AS selected_draft
            FROM $page
            WHERE file_name = :file_name
            AND draft = (
                CASE
                    WHEN EXISTS(SELECT 1 FROM $page WHERE file_name = :file_name AND draft = :requested_draft)
                    THEN :requested_draft
                    ELSE (
                        SELECT COALESCE(
                            (SELECT MAX(draft) FROM $page WHERE file_name = :file_name AND draft < :requested_draft),
                            (SELECT MIN(draft) FROM $page WHERE file_name = :file_name)
                        )
                    )
                END
            )";
    
        $params = [
            ':file_name' => $file_name,
            ':requested_draft' => $requestedDraft
        ];
    } else {
        // No draft specified, get the highest draft with max_draft info

        $dbPath = '../database/db.db';
        if (!file_exists($dbPath)) {
            die("Error: Database file not found at $dbPath");
        }

        $db = new PDO("sqlite:$dbPath");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $query = "SELECT * FROM $page WHERE file_name = :file_name";
    
        $params = [
            ':file_name' => $file_name
        ];
    }
    
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    
    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        // Start of the HTML
        echo <<<EOT
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/style.css">
    <title>{$row['header']}</title>
    <style>
    p {
        text-indent: 60px;
    }
    .pagetitle {
	margin-bottom: 0;
	font-size: 48px;
    </style>
</head>
<body>
EOT;
        include '../resources/header.php';
        echo <<<EOT
<div style="height: 60px;"></div>
<div class="content">
    <div class="content-main">
        <a href="/$page">&lt;&lt;&lt;Back to 
EOT;
        echo ucfirst($page);
        echo <<<EOT
</a>
        <h1 class="pagetitle">{$row['header']}</h1>
EOT;
        include $attributes;// '../resources/post-attrs.php';
        echo <<<EOT
        {$row['text']}
    </div>
    <div id="thoughts-div">
        <a href="/$page">&lt;&lt;&lt;Back to 
EOT;
        echo ucfirst($page);
        echo <<<EOT
</a>
    </div>
</div>
EOT;
        include '../resources/footer.php';
        echo <<<EOT
</body>
</html>
EOT;
    } else {
        echo "No posts found for file name $file_name";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

