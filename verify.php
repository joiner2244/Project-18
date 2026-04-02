<?php
function checkVotingAge() 
{
    $birthYEAR = $_POST['birth_year'];
    $currentYEAR = 2026;
    $age = $currentYEAR-$birthYEAR;

    if ($age >=18)
        {
            echo "<h1 style='color:green'>Verification Successful</h1>";
        }
        else
        {
            echo "<h1 style='color:red;'>Access Denied: Under 18</h1>";
        }
}
checkVotingAge()
?>