<?php
    $conn = mysqli_connect("localhost",'jankistu_jankistudent','janki@2023','jankistu_food_era');
    if(!$conn)
    {
        echo mysqli_error($conn);
    }
?>  