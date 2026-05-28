<!DOCTYPE html>
<html>
<head>
    <title>PHP and XML Webpage</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            padding:20px;
        }

        h1{
            color:darkblue;
        }

        .student{
            background:white;
            padding:15px;
            margin-bottom:10px;
            border-radius:8px;
            box-shadow:0 0 5px gray;
        }
    </style>
</head>

<body>

<h1>Student Information</h1>

<?php

// Load XML file
$xml = simplexml_load_file("students.xml");

// Check if file loaded successfully
if($xml){

    // Loop through each student
    foreach($xml->student as $student){

        echo "<div class='student'>";

        echo "<h3>Name: " . $student->name . "</h3>";

        echo "<p>Course: " . $student->course . "</p>";

        echo "<p>Year: " . $student->year . "</p>";

        echo "</div>";
    }

}else{
    echo "Failed to load XML file.";
}

?>

</body>
</html>