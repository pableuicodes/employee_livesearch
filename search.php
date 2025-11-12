<?php
// Mock employee list (for demo)
$employees = [
  ["empNum" => "E001", "first" => "John", "middle" => "Paul", "last" => "Smith"],
  ["empNum" => "E002", "first" => "Mary", "middle" => "Anne", "last" => "Johnson"],
  ["empNum" => "E003", "first" => "Johnny", "middle" => "Lee", "last" => "Walker"],
  ["empNum" => "E004", "first" => "Paula", "middle" => "Jane", "last" => "Brown"],
  ["empNum" => "E005", "first" => "Michael", "middle" => "John", "last" => "Adams"]
];

if (isset($_POST['query'])) {
  $query = strtolower(trim($_POST['query']));
  $results = [];

  foreach ($employees as $emp) {
    $fullName = $emp['first'] . " " . $emp['middle'] . " " . $emp['last'];
    if (strpos(strtolower($fullName), $query) !== false) {
      // highlight matching text
      $highlighted = preg_replace("/($query)/i", "<b>$1</b>", htmlspecialchars($fullName));
      $results[] = "<div data-empnum='{$emp['empNum']}'>$highlighted</div>";
    }
  }

  echo empty($results) ? "<div>No results found</div>" : implode("", $results);
}
?>
