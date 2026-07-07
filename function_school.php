<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Function and Class</title>
</head>
<body>

<?php

class School
{
    public $name;
    public $yearEstablished;
    public $location;
    public $courses;

    // Constructor
    public function __construct($name, $yearEstablished, $location, $courses)
    {
        $this->name = $name;
        $this->yearEstablished = $yearEstablished;
        $this->location = $location;
        $this->courses = $courses;
    }

    // Method to display student information
    public function displayingInfo()
    {
        echo "<h2>School Information</h2>";
        echo "Name: " . $this->name . "<br>";
        echo "YearEstablished: " . $this->yearEstablished . "<br>";
        echo "Location:". $this->location . "<br>";
        
        echo "Courses: " . $this->courses . "<br>";
    }
}

$school = new School(
    "Central Philippine Nazarene College",
    "1964",
    "Montebello Site Saint Mary's Drive, Apas, Cebu City, 6000 Cebu",
    "Theology"
);

// Call the method
$school->displayingInfo();

?>

</body>
</html>