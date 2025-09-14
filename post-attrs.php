<?php
// Process tags into clickable links while keeping the same layout
//$tagArray = explode(', ', $row['tags']);
//echo "faggot";
//$tagLinks = array_map(function($tag) use ($page) {
//    return "<a href='/$page/?tags=" . urlencode(trim($tag)) . "'>" . 
//           htmlspecialchars(trim($tag)) . "</a>";
//}, $tagArray);

echo " <div class=\"grid\" style=\"margin-bottom: 20;\">\n";
echo " <p class=\"blog-date\" style=\"margin-bottom: 0;\"><strong>Date: </strong>" . $row['date_splash'] . "</p>";
echo " <p class=\"blog-date\" style=\"margin-bottom: 0;\"><strong>Words: </strong>" . $row['word_count'] . "</p>";
echo " <p class=\"blog-date\" style=\"margin-bottom: 0;\"><strong>Draft: </strong>";

// Get the max draft number
$maxDraftQuery = "SELECT MAX(draft) as max_draft FROM $page WHERE file_name = :file_name";
$maxDraftStmt = $db->prepare($maxDraftQuery);
$maxDraftStmt->execute([':file_name' => $file_name]);
$maxDraftResult = $maxDraftStmt->fetch(PDO::FETCH_ASSOC);
$maxDraft = $maxDraftResult['max_draft'];

// Only show "previous" link if we're not at draft 1  
if ($row['draft'] > 1) {
    echo "<a href=\"?draft=" . ($row['draft'] - 1) . "\">&lt;</a> ";
}

echo $row['draft'];

// Check if we're at the max draft
if ($row['draft'] == $maxDraft) {
    echo " (Most recent)";
} else {
    echo " <a href=\"?draft=" . ($row['draft'] + 1) . "\">&gt;</a> &middot; <a href=\"?draft=$maxDraft\">Most recent</a>";
}

echo "</p>";
echo " </div>\n";
?>

