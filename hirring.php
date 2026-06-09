<?php
// This file displays job listings.
// It is included by index.php, so web_root and $mydb are already defined.

// Check if 'search' parameter is set for filtering job listings
$COMPANYNAME = "";
if (isset($_GET["search"])) {
    $COMPANYNAME = $mydb->escape_value($_GET["search"]);
}

// Construct the SQL query to retrieve job listings
if (!empty($COMPANYNAME)) {
    $sql = "SELECT * FROM `tblcompany` c,`tbljob` j WHERE c.`COMPANYID`=j.`COMPANYID` AND COMPANYNAME LIKE '%{$COMPANYNAME}%' ORDER BY DATEPOSTED DESC";
} else {
    $sql = "SELECT * FROM `tblcompany` c,`tbljob` j WHERE c.`COMPANYID`=j.`COMPANYID` ORDER BY DATEPOSTED DESC";
}
$mydb->setQuery($sql);
$cur = $mydb->loadResultList();

// End of PHP block. HTML content follows.
?>

<section id="content">
    <div class="container content">     
    <!-- Service Blocks -->
        
<table id="dash-table" class="table table-hover">
    <thead>
        <th>Job Title</th>
        <th>Company</th>
        <th>Location</th>
        <th>Date Posted</th>
    </thead>
    <tbody>
    <?php
    // Loop through the results and display each job listing
    foreach ($cur as $result) {
        echo '<tr>';
        echo '<td><a href="'.web_root.'index.php?q=viewjob&search='.$result->JOBID.'">'.$result->OCCUPATIONTITLE.'</a></td>';
        echo '<td>'.$result->COMPANYNAME.'</td>';
        echo '<td>'.$result->COMPANYADDRESS.'</td>';
        echo '<td>'.date_format(date_create($result->DATEPOSTED),'m/d/Y').'</td>';
        echo '</tr>';
    }
    ?> 
    </tbody>
</table>

   </div>
</section>


