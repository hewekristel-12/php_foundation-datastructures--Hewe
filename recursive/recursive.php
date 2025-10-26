<?php
$library = [
    "Fiction" => [
        "Fantasy" => ["Harry Potter", "The Hobbit"],
        "Mystery" => ["Sherlock Holmes", "Gone Girl"]
    ],
    "Non-Fiction" => [
        "Science" => ["A Brief History of Time", "The Selfish Gene"],
        "Biography" => ["Steve Jobs", "Becoming"]
    ]
];

function displayLibrary($library, $indent = 0) {
    foreach ($library as $key => $value) {
        if (is_array($value)) {
            echo str_repeat("&nbsp;", $indent * 4) . $key . "<br>";
            displayLibrary($value, $indent + 1);
        } else {
            echo str_repeat("&nbsp;", ($indent + 1) * 4) . $value . "<br>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recursive Directory Display</title>
</head>
<body>
    <h3>Library Categories:</h3>
    <?php displayLibrary($library); ?>
</body>
</html>